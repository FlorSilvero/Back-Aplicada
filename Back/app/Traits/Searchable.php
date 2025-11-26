<?php

// app\Traits\Searchable.php


namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Búsqueda por título usando columna title_search y trigram similarity.
     * Requiere que la migration haya creado title_search y el índice trigram.
     */
    public function scopeSearchByTitle(Builder $query, string $term): Builder {
        $norm = $this->normalizeTerm($term);
        // Usamos ILIKE para coincidencia simple y operador % (pg_trgm) para similaridad
        return $query->whereRaw("title_search ILIKE ?", ["%{$norm}%"])
                     ->orderByRaw("similarity(title_search, ?) DESC", [$norm]);
    }

    /**
     * Búsqueda full-text usando search_document (tsvector).
     * Requiere triggers que mantengan search_document.
     */
    public function scopeSearchFullText(Builder $query, string $term): Builder
    {
        $ts = $this->prepareTsQuery($term);
        return $query->whereRaw("search_document @@ plainto_tsquery('simple', unaccent(?))", [$ts])
                     ->orderByRaw("ts_rank(search_document, plainto_tsquery('simple', unaccent(?))) DESC", [$ts]);
    }

    /**
     * Combinada: intenta título exacto/like, luego trigram, luego full text ranking.
     */
    public function scopeSearchCombined(Builder $query, string $term): Builder
    {
        $norm = $this->normalizeTerm($term);
        $ts = $this->prepareTsQuery($term);

        return $query->whereRaw(
            "(title_search ILIKE ? OR title_search % ? OR search_document @@ plainto_tsquery('simple', unaccent(?)))",
            ["%{$norm}%", $norm, $ts]
        )
        ->orderByRaw("
            CASE
                WHEN title_search ILIKE ? THEN 1
                WHEN title_search % ? THEN 2
                ELSE 3
            END ASC,
            ts_rank(search_document, plainto_tsquery('simple', unaccent(?))) DESC,
            similarity(title_search, ?) DESC
        ", ["%{$norm}%", $norm, $ts, $norm]);
    }

    private function normalizeTerm(string $t): string
    {
        // Mínima normalización: lower + trim. unaccent se aplica en DB via functions.
        return mb_strtolower(trim($t), 'UTF-8');
    }

    private function prepareTsQuery(string $t): string
    {
        // convertir espacios a AND para plainto_tsquery es suficiente; DB hace unaccent
        $parts = preg_split('/\s+/', trim($t));
        $parts = array_filter($parts, fn($p) => $p !== '');
        return implode(' & ', $parts);
    }
}