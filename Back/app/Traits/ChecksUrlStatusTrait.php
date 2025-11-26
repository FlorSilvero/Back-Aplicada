<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Material;
use Carbon\Carbon;
use Illuminate\Http\Client\Pool;

trait ChecksUrlStatusTrait {
    /**
     * Verifica el estado de las URLs de materiales.
     * Se puede ejecutar desde un comando o desde el servicio de materiales.
     * Se basa en un sistema por tandas (chunks) y usa peticiones concurrentes
     * para mejorar el rendimiento y reducir el tiempo total de verificación.
     * 
     * @param bool $onlyOld Si es true, solo verifica URLs que nunca se verificaron o que tienen más de 1 mes sin verificar
     * @param int $chunkSize Tamaño del chunk para procesamiento en lotes
     * @param callable|null $callback Función opcional que se ejecuta por cada URL verificada. Recibe: (id, url, status, prevStatus, changed)
     * @return array Array con información de la verificación
     */

    public function checkMaterialUrls($onlyOld = true, int $chunkSize = 50, ?callable $callback = null): array {

        // Traer solo los campos necesarios para la verificación, sin cargar todo el modelo
        $query = Material::select('id', 'url', 'status_url', 'last_checked_at')
            ->whereNotNull('url') // Solo materiales con URL definida
            ->where('url', '!=', ''); // Y que no esté vacía

        // Evitar revisar materiales agregados recientemente
        if ($onlyOld) {
            $query->where(function ($q) {
                $q->whereNull('last_checked_at')
                  ->orWhere('last_checked_at', '<=', now()->subMonth());
            });
        }

        $totalChecked = 0;
        $updated = 0;
        $results = []; // Almacenar resultados para el resumen

        // Procesar por chunks para no cargar todo en memoria
        $query->chunkById($chunkSize, function($materials) use (&$updated, &$totalChecked, &$results, $callback) {
            $totalChecked += $materials->count();

            // Primer intento: usar pool para peticiones concurrentes (rápido)
            try {
                $responses = Http::pool(function (Pool $pool) use ($materials) {
                    foreach ($materials as $m) {
                        // Usar User-Agent para evitar bloqueos y intentar HEAD primero
                        $pool->as((string) $m->id)
                            ->withOptions([
                                'timeout' => 10,
                                'headers' => [
                                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                                ]
                            ])
                            ->head($m->url);
                    }
                });

                foreach ($materials as $m) {
                    $resp = $responses[(string) $m->id] ?? null;
                    $status = false;
                    $httpStatus = null;
                    $error = null;

                    // Verificar si HEAD fue exitoso
                    if ($resp && method_exists($resp, 'successful')) {
                        $status = $resp->successful() || $resp->isRedirect();
                        $httpStatus = $resp->status();
                    }
                    
                    // Si HEAD no fue exitoso o no hay respuesta, intentar con GET
                    if (!$status) {
                        try {
                            $getResp = Http::timeout(10)
                                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                                ->get($m->url);
                            
                            if ($getResp && method_exists($getResp, 'successful')) {
                                $status = $getResp->successful() || $getResp->isRedirect();
                                $httpStatus = $getResp->status();
                            }
                        } catch (\Throwable $getEx) {
                            // Si GET también falla, la URL está inactiva
                            $status = false;
                            $error = $getEx->getMessage();
                        }
                    }

                    // Normalizar valor previo a booleano
                    $prev = filter_var($m->status_url, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    $prev = $prev === null ? false : $prev;

                    // Detectar si esta URL nunca fue verificada (last_checked_at null o fecha antigua < 1990) - para el toast d verificar una url editada/recien creada
                    $wasNeverVerified = is_null($m->last_checked_at) || 
                                       ($m->last_checked_at && $m->last_checked_at->year < 1990);

                    // Actualizar solo cuando sea necesario para reducir escrituras
                    $now = now();
                    $needsStatusUpdate = ($prev !== $status);
                    // Solo contar como "cambio" si NO era una URL nunca verificada - para el toast d verificar una url editada/recien creada
                    $changed = $needsStatusUpdate && !$wasNeverVerified;

                    if ($needsStatusUpdate) {
                        $m->update(['status_url' => $status, 'last_checked_at' => $now]);
                        if ($changed) {
                            $updated++;
                        }
                    } else {
                        // Si no cambió el status, solo actualizar last_checked_at para marcar la comprobación
                        $m->update(['last_checked_at' => $now]);
                    }

                    // Guardar resultado para el resumen
                    $results[] = [
                        'id' => $m->id,
                        'url' => $m->url,
                        'status' => $status,
                        'prev_status' => $prev,
                        'changed' => $changed,
                        'http_status' => $httpStatus
                    ];

                    // Ejecutar callback si está definido
                    if ($callback) {
                        $callback($m->id, $m->url, $status, $prev, $changed, $httpStatus);
                    }
                }

            } catch (\Throwable $e) {
                // Si la pool falla (por ejemplo por URLs malformadas o errores de red grandes),
                // hacemos fallback a comprobaciones individuales para la tanda actual.
                Log::warning('Pool de Http falló en checkMaterialUrls: ' . $e->getMessage());

                foreach ($materials as $m) {
                    $status = false;
                    $httpStatus = null;
                    $error = null;
                    
                    try {
                        // Intentar primero con HEAD
                        $resp = Http::timeout(10)
                            ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                            ->head($m->url);
                        
                        if ($resp && method_exists($resp, 'successful')) {
                            $status = $resp->successful() || $resp->isRedirect();
                            $httpStatus = $resp->status();
                        } else {
                            // Si HEAD falla, intentar con GET
                            $getResp = Http::timeout(10)
                                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                                ->get($m->url);
                            
                            if ($getResp && method_exists($getResp, 'successful')) {
                                $status = $getResp->successful() || $getResp->isRedirect();
                                $httpStatus = $getResp->status();
                            }
                        }
                    } catch (\Throwable $ex) {
                        $status = false;
                        $error = $ex->getMessage();
                        
                        // Si HEAD falló, intentar GET como último recurso
                        if (str_contains($ex->getMessage(), 'HEAD') || !$status) {
                            try {
                                $getResp = Http::timeout(10)
                                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                                    ->get($m->url);
                                
                                if ($getResp && method_exists($getResp, 'successful')) {
                                    $status = $getResp->successful() || $getResp->isRedirect();
                                    $httpStatus = $getResp->status();
                                    $error = null;
                                }
                            } catch (\Throwable $getEx) {
                                // Si GET también falla, la URL está inactiva
                                $status = false;
                            }
                        }
                    }

                    $prev = filter_var($m->status_url, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    $prev = $prev === null ? false : $prev;

                    // Detectar si esta URL nunca fue verificada (last_checked_at null o fecha antigua < 1990) para el toast d verificar una url editada/recien creada
                    $wasNeverVerified = is_null($m->last_checked_at) || 
                                       ($m->last_checked_at && $m->last_checked_at->year < 1990);

                    $now = now();
                    // Solo contar como "cambio" si NO era una URL nunca verificada para el toast d verificar una url editada/recien creada
                    $statusChanged = ($prev !== $status);
                    $changed = $statusChanged && !$wasNeverVerified;
                    
                    if ($statusChanged) {
                        $m->update(['status_url' => $status, 'last_checked_at' => $now]);
                        if ($changed) {
                            $updated++;
                        }
                    } else {
                        $m->update(['last_checked_at' => $now]);
                    }

                    // Guardar resultado para el resumen
                    $results[] = [
                        'id' => $m->id,
                        'url' => $m->url,
                        'status' => $status,
                        'prev_status' => $prev,
                        'changed' => $changed,
                        'http_status' => $httpStatus
                    ];

                    // Ejecutar callback si está definido
                    if ($callback) {
                        $callback($m->id, $m->url, $status, $prev, $changed, $httpStatus);
                    }
                }
            }
        });

        // Retorno resumen con resultados detallados
        return [
            'total_checked' => $totalChecked,
            'checked_changed' => $updated,
            'checked_at' => now()->toDateTimeString(),
            'results' => $results
        ];

    }


    /**
     * Verifica si una URL responde correctamente (2xx o 3xx)
     * Intenta primero con HEAD, y si falla, intenta con GET
     */
    private function checkUrlStatus(string $url): bool {
        try {
            // Intentar primero con HEAD
            $response = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                ->head($url);

            if ($response && method_exists($response, 'successful')) {
                return $response->successful() || $response->isRedirect();
            }
            
            // Si HEAD falla, intentar con GET
            $getResponse = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'])
                ->get($url);
            
            if ($getResponse && method_exists($getResponse, 'successful')) {
                return $getResponse->successful() || $getResponse->isRedirect();
            }
            
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }


}