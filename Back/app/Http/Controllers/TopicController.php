<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use App\Services\TopicService;
use App\Support\ApiResponse;
use App\Http\Response\TopicResponse;
use App\Http\Resources\Topic\TopicResource;
use App\Http\Requests\topic\{StoreTopicRequest, UpdateTopicRequest};
use App\Traits\ValidationRulesExtractor;

/**
 * @tags Topic
 */
class TopicController extends Controller {

    use ValidationRulesExtractor;

    //Servicio para manejar la logica de negocio de Topics
    protected TopicService $topicService;

    //Inyección de dependencias del servicio
    public function __construct(TopicService $topicService){
        $this->topicService = $topicService;

        // Solo administradores pueden acceder a TODAS las rutas de temas
        // Aplicar middleware de admin sólo a rutas de modificación. Permitir
        // que usuarios autenticados (rol 'user') accedan a index/show/references.
        $this->middleware('role:admin')->except(['index', 'show', 'references']);
    }

    /**
     * List all topics
     * 
     * Retrieves a complete list of all academic topics in the system.
     * Topics are used to categorize diplomas, courses, and modules.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function index(): JsonResponse {

        //$this->authorize('viewAny', Topic::class);
        
        $topics = $this->topicService->all(); // <-- Obtiene todos los topics
        
        return ApiResponse::success(TopicResource::collection($topics), 'Topics retrieved successfully');
    }


    /**
     * Create a new topic
     * 
     * Creates a new academic topic with the provided name.
     * Topic names must be unique in the system.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function store(StoreTopicRequest $request): JsonResponse {
        
        //$this->authorize('create', Topic::class);
        
        $topic = $this->topicService->create($request->validated());

        return ApiResponse::success(new TopicResource($topic), 'Topic creado exitosamente.', 201);
    }

    
    /**
     * Get a specific topic
     * 
     * Retrieves detailed information about a specific topic by its ID.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function show($id): JsonResponse {
        //$this->authorize('view', Topic::class);
        
        $topic = $this->topicService->getById((int)$id);
        
        return ApiResponse::success(new TopicResource($topic), 'Topic retrieved successfully'); 
    }

    /**
     * Update a topic
     * 
     * Updates the name of an existing topic.
     * The new name must be unique in the system.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function update(UpdateTopicRequest $request, $id): JsonResponse {
        //$this->authorize('update', $topic);

        $topic = $this->topicService->update((int)$id, $request->validated());

        return ApiResponse::success(new TopicResource($topic), 'Topic actualizado exitosamente.');
    }

    /**
     * Delete a topic
     * 
     * Permanently deletes a topic from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {
        //$this->authorize('delete', Topic::class);
        
        $topic = $this->topicService->getById((int)$id);
        
        $isDeleted = $this->topicService->delete((int)$id);

        if(!$isDeleted){
            return ApiResponse::error('Error deleting topic.', 500);
        }
        return ApiResponse::success(null, 'Topic deleted successfully.');
    }

    /**
     * Get topic references
     * 
     * Retrieves all diplomas, courses, and modules that use this topic.
     * Useful for understanding the impact before deleting a topic.
     * 
     * @tags Topic
     * @return JsonResponse
     */
    public function references($id): JsonResponse {
        //$this->authorize('view', Topic::class);
        
        $references = $this->topicService->getReferences((int)$id)->toArray();

        return ApiResponse::success($references, 'Topic references retrieved successfully.');
    }
}
