<?php

namespace App\Http\Resources\course;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Http\Resources\course\CourseResource;

class CoursePaginatedCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => CourseResource::collection($this->collection),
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
                'academic_areas' => request('academic_areas'),
                'topics' => request('topics'),
                'creation_date' => request('creation_date'),
                'creation_date_from' => request('creation_date_from'),
                'creation_date_to' => request('creation_date_to'),
                'duration' => request('duration'),
                'sort_by' => request('sort_by', 'created_at'),
                'sort_direction' => request('sort_direction', 'desc'),
                'per_page' => request('per_page', 15),
            ],
        ];
    }

    /**
     * Obtener filtros aplicados para mostrar como tags
     */
    private function getAppliedFilters($request)
    {
        $applied = [];

        // Filtros por múltiples áreas académicas
        if ($request->get('academic_areas')) {
            $areaIds = is_array($request->get('academic_areas')) 
                ? $request->get('academic_areas') 
                : explode(',', $request->get('academic_areas'));
            
            foreach ($areaIds as $areaId) {
                $applied[] = [
                    'type' => 'academic_area',
                    'value' => $areaId,
                    'label' => $this->getAcademicAreaName($areaId),
                    'removable' => true
                ];
            }
        }

        // Filtros por múltiples topics
        if ($request->get('topics')) {
            $topicIds = is_array($request->get('topics')) 
                ? $request->get('topics') 
                : explode(',', $request->get('topics'));
            
            foreach ($topicIds as $topicId) {
                $applied[] = [
                    'type' => 'topic',
                    'value' => $topicId,
                    'label' => $this->getTopicName($topicId),
                    'removable' => true
                ];
            }
        }

        if ($request->get('creation_date')) {
            $applied[] = [
                'type' => 'creation_date',
                'value' => $request->get('creation_date'),
                'label' => 'Fecha: ' . $request->get('creation_date'),
                'removable' => true
            ];
        }

        if ($request->get('creation_date_from') || $request->get('creation_date_to')) {
            $label = 'Rango: ';
            if ($request->get('creation_date_from')) {
                $label .= 'Desde ' . $request->get('creation_date_from');
            }
            if ($request->get('creation_date_to')) {
                $label .= ($request->get('creation_date_from') ? ' hasta ' : 'Hasta ') . $request->get('creation_date_to');
            }
            
            $applied[] = [
                'type' => 'date_range',
                'value' => $request->get('creation_date_from') . '|' . $request->get('creation_date_to'),
                'label' => $label,
                'removable' => true
            ];
        }

        if ($request->get('duration')) {
            $applied[] = [
                'type' => 'duration',
                'value' => $request->get('duration'),
                'label' => 'Duración: ' . $request->get('duration'),
                'removable' => true
            ];
        }

        return $applied;
    }

    private function getAcademicAreaName($id)
    {
        try {
            $area = AcademicArea::find($id);
            return $area ? $area->name : "Área Académica #{$id}";
        } catch (\Exception $e) {
            return "Área Académica #{$id}";
        }
    }

    private function getTopicName($id)
    {
        try {
            $topic = Topic::find($id);
            return $topic ? $topic->name : "Tema #{$id}";
        } catch (\Exception $e) {
            return "Tema #{$id}";
        }
    }
}