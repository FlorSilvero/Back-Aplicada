<?php

namespace App\Http\Resources\diploma;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\AcademicArea;
use App\Models\Topic;

class DiplomaPaginatedCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => DiplomaResource::collection($this->collection),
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
                'academic_area_id' => request('academic_area_id'),
                'topic_id' => request('topic_id'),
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

        if ($request->get('academic_area_id')) {
            $applied[] = [
                'type' => 'academic_area',
                'value' => $request->get('academic_area_id'),
                'label' => $this->getAcademicAreaName($request->get('academic_area_id')),
                'removable' => true
            ];
        }

        if ($request->get('topic_id')) {
            $applied[] = [
                'type' => 'topic',
                'value' => $request->get('topic_id'),
                'label' => $this->getTopicName($request->get('topic_id')),
                'removable' => true
            ];
        }

        if ($request->get('creation_date')) {
            $applied[] = [
                'type' => 'creation_date',
                'value' => $request->get('creation_date'),
                'label' => 'Fecha: ' . $request->get('creation_date'),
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