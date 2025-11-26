<?php

namespace App\Http\Resources\material;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Module;
use App\Http\Resources\material\MaterialResource;

class MaterialPaginatedCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => MaterialResource::collection($this->collection),
            'pagination' => [
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
                'has_more_pages' => $this->hasMorePages(),
                'next_page_url' => $this->nextPageUrl(),
                'prev_page_url' => $this->previousPageUrl(),
            ],
            'applied_filters' => $this->getAppliedFilters($request),
            'filters' => [
                'search' => request('search'),
                'format' => request('format'),
                'type' => request('type'),
                'module_id' => request('module_id'),
                'date_from' => request('date_from'),
                'date_to' => request('date_to'),
                'sort_by' => request('sort_by', 'created_at'),
                'sort_direction' => request('sort_direction', 'desc'),
                'per_page' => request('per_page', 15),
            ],
        ];
    }

    /**
     * Get the applied filters with their display names
     * Sigue el mismo patrón que CoursePaginatedCollection y DiplomaPaginatedCollection
     */
    private function getAppliedFilters(Request $request): array
    {
        $applied = [];

        if ($request->get('format')) {
            $applied[] = [
                'type' => 'format',
                'value' => $request->get('format'),
                'label' => 'Formato: ' . $request->get('format'),
                'removable' => true
            ];
        }

        if ($request->get('type')) {
            $applied[] = [
                'type' => 'type',
                'value' => $request->get('type'),
                'label' => 'Tipo: ' . ucfirst($request->get('type')),
                'removable' => true
            ];
        }

        if ($request->get('module_id')) {
            $applied[] = [
                'type' => 'module',
                'value' => $request->get('module_id'),
                'label' => $this->getModuleName($request->get('module_id')),
                'removable' => true
            ];
        }

        if ($request->get('date_from') || $request->get('date_to')) {
            $label = 'Rango de fechas: ';
            if ($request->get('date_from')) {
                $label .= 'Desde ' . $request->get('date_from');
            }
            if ($request->get('date_to')) {
                $label .= ($request->get('date_from') ? ' hasta ' : 'Hasta ') . $request->get('date_to');
            }
            
            $applied[] = [
                'type' => 'date_range',
                'value' => ($request->get('date_from') ?? '') . '|' . ($request->get('date_to') ?? ''),
                'label' => $label,
                'removable' => true
            ];
        }

        return $applied;
    }

    /**
     * Obtener el nombre del módulo por su ID
     */
    private function getModuleName($id)
    {
        try {
            $module = Module::find($id);
            return $module ? $module->title : "Módulo #{$id}";
        } catch (\Exception $e) {
            return "Módulo #{$id}";
        }
    }
}