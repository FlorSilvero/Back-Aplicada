<?php

namespace App\Http\Resources\module;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Http\Resources\module\ModuleResource;

class ModulePaginatedCollection extends ResourceCollection
{
    protected $filtersApplied;
    protected $searchTerm;

    public function __construct($resource, $filtersApplied = [], $searchTerm = null)
    {
        parent::__construct($resource);
        $this->filtersApplied = $filtersApplied;
        $this->searchTerm = $searchTerm;
    }

    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'success' => true,
            'message' => 'Modules retrieved successfully',

            'data' => ModuleResource::collection($this->collection),

            'search_term' => $this->searchTerm,
            'applied_filters' => $this->getAppliedFilters(),
            //'filters' => $this->getAvailableFilters(),

            'pagination' => [
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
                'has_more_pages' => $this->hasMorePages(),
            ],
        ];
    }

    /**
     * Get the applied filters with their display names
     */
    private function getAppliedFilters(): array
    {
        $applied = [];
        
        if (!empty($this->filtersApplied['academic_area_id'])) {
            $area = AcademicArea::find($this->filtersApplied['academic_area_id']);
            if ($area) {
                $applied['academic_area'] = [
                    'id' => $area->id,
                    'name' => $area->name,
                    'type' => 'Academic Area'
                ];
            }
        }

        if (!empty($this->filtersApplied['topic_id'])) {
            $topic = Topic::find($this->filtersApplied['topic_id']);
            if ($topic) {
                $applied['topic'] = [
                    'id' => $topic->id,
                    'name' => $topic->name,
                    'type' => 'Theme'
                ];
            }
        }

        if (!empty($this->filtersApplied['author_id'])) {
            $author = Author::find($this->filtersApplied['author_id']);
            if ($author) {
                $applied['author'] = [
                    'id' => $author->id,
                    'name' => $author->name . ' ' . $author->last_name,
                    'type' => 'Author'
                ];
            }
        }

        if (!empty($this->filtersApplied['date_from']) || !empty($this->filtersApplied['date_to'])) {
            $dateRange = '';
            if (!empty($this->filtersApplied['date_from']) && !empty($this->filtersApplied['date_to'])) {
                $dateRange = $this->filtersApplied['date_from'] . ' to ' . $this->filtersApplied['date_to'];
            } elseif (!empty($this->filtersApplied['date_from'])) {
                $dateRange = 'From ' . $this->filtersApplied['date_from'];
            } elseif (!empty($this->filtersApplied['date_to'])) {
                $dateRange = 'Until ' . $this->filtersApplied['date_to'];
            }
            
            if ($dateRange) {
                $applied['date'] = [
                    'name' => $dateRange,
                    'type' => 'Date'
                ];
            }
        }

        return $applied;
    }

    /**
     * Get available filter options
     */
    private function getAvailableFilters(): array
    {
        return [
            'academic_areas' => AcademicArea::select('id', 'name')->get(),
            'topics' => Topic::select('id', 'name')->get(),
            'authors' => Author::select('id', 'name', 'last_name')->get()->map(function($author) {
                return [
                    'id' => $author->id,
                    'name' => $author->name . ' ' . $author->last_name
                ];
            }),
        ];
    }
}