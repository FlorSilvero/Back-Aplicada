<?php

namespace Tests\Unit\Traits;

use Tests\TestCase;
use App\Traits\ValidationTrait;

class ValidationTraitTest extends TestCase
{
    use ValidationTrait;

    /** @test */
    public function it_validates_per_page_using_trait()
    {
        $this->assertEquals(15, $this->validatePerPage(15));
        $this->assertEquals(5, $this->validatePerPage(1));
        $this->assertEquals(100, $this->validatePerPage(200));
    }

    /** @test */
    public function it_validates_sort_by_using_trait()
    {
        $allowedFields = ['title', 'created_at'];
        
        $this->assertEquals('title', $this->validateSortBy('title', $allowedFields));
        $this->assertEquals('created_at', $this->validateSortBy('invalid', $allowedFields));
    }

    /** @test */
    public function it_validates_sort_direction_using_trait()
    {
        $this->assertEquals('asc', $this->validateSortDirection('asc'));
        $this->assertEquals('desc', $this->validateSortDirection('desc'));
        $this->assertEquals('desc', $this->validateSortDirection('invalid'));
    }
}
