<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Services\Contracts\{BaseServiceInterface, PaginableServiceInterface};
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * StreamableServiceInterface
 * 
 * Para servicios que manejan entidades con capacidad de streaming
 * (videos, imágenes, archivos)
 * 
 * Implementado por: MaterialService
 */
interface StreamableServiceInterface extends BaseServiceInterface, PaginableServiceInterface{
    // Stream de un recurso (video, imagen, archivo)
    public function streamResource(int $id): StreamedResponse;
}