<?php

namespace Tests\Unit\Utils;

use Tests\TestCase;
use App\Utils\RelationUtils;
use App\Models\Diploma;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RelationUtilsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_syncs_many_to_many_relations()
    {
        $diploma = Diploma::factory()->create();
        $areas = AcademicArea::factory()->count(3)->create();
        $authors = Author::factory()->count(2)->create();
        
        $relations = [
            'academic_areas' => $areas->pluck('id')->toArray(),
            'authors' => $authors->pluck('id')->toArray(),
        ];
        
        $relationMap = [
            'academic_areas' => 'academicAreas',
            'authors' => 'authors',
        ];
        
        RelationUtils::syncManyToMany($diploma, $relations, $relationMap);
        
        $this->assertCount(3, $diploma->academicAreas);
        $this->assertCount(2, $diploma->authors);
    }

    /** @test */
    public function it_detaches_relations_when_empty_array_provided()
    {
        $diploma = Diploma::factory()->create();
        $areas = AcademicArea::factory()->count(3)->create();
        
        // Primero adjuntar
        $diploma->academicAreas()->attach($areas->pluck('id')->toArray());
        $this->assertCount(3, $diploma->academicAreas);
        
        // Luego limpiar con array vacío
        $relations = [
            'academic_areas' => [],
        ];
        
        $relationMap = [
            'academic_areas' => 'academicAreas',
        ];
        
        RelationUtils::syncManyToMany($diploma, $relations, $relationMap);
        
        $this->assertCount(0, $diploma->fresh()->academicAreas);
    }

    /** @test */
    public function it_handles_missing_relations_gracefully()
    {
        $diploma = Diploma::factory()->create();
        
        $relations = [
            // No se proporciona 'academic_areas'
        ];
        
        $relationMap = [
            'academic_areas' => 'academicAreas',
        ];
        
        // No debe fallar
        RelationUtils::syncManyToMany($diploma, $relations, $relationMap);
        
        $this->assertTrue(true);
    }

    /** @test */
    public function it_syncs_belongs_to_relation()
    {
        $diploma = Diploma::factory()->create(['topic_id' => null]);
        $topic = Topic::factory()->create();
        
        $relations = [
            'topics' => [$topic->id],
        ];
        
        $relationMap = [
            'topics' => 'topic_id',
        ];
        
        RelationUtils::syncBelongsTo($diploma, $relations, $relationMap);
        
        $this->assertEquals($topic->id, $diploma->fresh()->topic_id);
    }

    /** @test */
    public function it_clears_belongs_to_when_empty_array()
    {
        $topic = Topic::factory()->create();
        $diploma = Diploma::factory()->create(['topic_id' => $topic->id]);
        
        $this->assertNotNull($diploma->topic_id);
        
        $relations = [
            'topics' => [],
        ];
        
        $relationMap = [
            'topics' => 'topic_id',
        ];
        
        RelationUtils::syncBelongsTo($diploma, $relations, $relationMap);
        
        $this->assertNull($diploma->fresh()->topic_id);
    }
}
