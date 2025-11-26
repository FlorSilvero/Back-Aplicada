<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Models\Author;
use App\Services\AuthorService;
use App\Support\ApiResponse;
use App\Http\Requests\author\{StoreauthorRequest, UpdateauthorRequest};
use App\Http\Resources\author\{AuthorResource, AuthorPaginatedCollection};
use App\Traits\ValidationRulesExtractor;

/**
 * @tags Author
 */
class AuthorController extends Controller {

    use ValidationRulesExtractor;

    //Servicio para manejar la lógica de negocio relacionada con Autores
    protected AuthorService $authorService;

    //Inyección de la dependencia del servicio
    public function __construct(AuthorService $authorService) {
        $this->authorService = $authorService;

        // Solo administradores pueden acceder a TODAS las rutas de autores
        //$this->middleware('role:admin');
    }


    /**
     * List all authors
     * 
     * Retrieves a complete list of all authors in the system.
     * Includes author name, last name, email, specialty, and DNI.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function index(): JsonResponse {
        //$this->authorize('viewAny', Author::class);
        
        $authors = $this->authorService->all();

        return ApiResponse::success(AuthorResource::collection($authors), 'Authors retrieved successfully');
    }

    /**
     * Create a new author
     * 
     * Creates a new author with the provided information including name, last name,
     * email, DNI, and optional specialty.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function store(StoreAuthorRequest $request): JsonResponse {
        //$this->authorize('create', Author::class);
        
        $author = $this->authorService->create($request->validated());

        return ApiResponse::success(new AuthorResource($author), 'Author creado exitosamente.');
    }

    /**
     * Get a specific author
     * 
     * Retrieves detailed information about a specific author by their ID.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function show($id): JsonResponse {
        //$this->authorize('view', Author::class);

        $author = $this->authorService->getById((int)$id);

        return ApiResponse::success(new AuthorResource($author), 'Author retrieved successfully');
    }


    /**
     * Update an author
     * 
     * Updates the information of an existing author.
     * Can update name, last name, email, DNI, and specialty.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function update(UpdateAuthorRequest $request, $id): JsonResponse {
        //$this->authorize('update', Author::class);

        $author = $this->authorService->getById((int)$id);
        
        $author = $this->authorService->update((int)$id, $request->validated());
        
        return ApiResponse::success(new AuthorResource($author->fresh()), 'Author actualizado exitosamente.');
    }

    /**
     * Get author references
     * 
     * Retrieves all diplomas, courses, and modules associated with this author.
     * Useful for understanding the author's contributions and impact before deletion.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function references($id): JsonResponse {
        //$this->authorize('view', Author::class);

        $authorReferences = $this->authorService->getReferences((int)$id);

        return ApiResponse::success(
            $authorReferences,
            'Author references retrieved successfully'
        );
        
    }

    /**
     * Delete an author
     * 
     * Permanently deletes an author from the system.
     * Check references before deletion to avoid orphaned content.
     * 
     * @tags Author
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse {
        //$this->authorize('delete', Author::class);

        $author = $this->authorService->getById((int)$id);
        
        $isDeleted = $this->authorService->delete((int)$id);
        
        if (!$isDeleted) {
            throw new \RuntimeException('Could not delete author');
        }
        return ApiResponse::success(null, 'Author deleted successfully');
    }
}
