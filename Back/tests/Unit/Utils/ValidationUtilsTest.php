<?php

namespace Tests\Unit\Utils;

use Tests\TestCase;
use App\Utils\ValidationUtils;

class ValidationUtilsTest extends TestCase
{
    /** @test */
    public function it_validates_per_page_within_limits()
    {
        $this->assertEquals(15, ValidationUtils::validatePerPage(15));
        $this->assertEquals(50, ValidationUtils::validatePerPage(50));
        $this->assertEquals(100, ValidationUtils::validatePerPage(100));
    }

    /** @test */
    public function it_clamps_per_page_to_minimum()
    {
        $this->assertEquals(5, ValidationUtils::validatePerPage(1));
        $this->assertEquals(5, ValidationUtils::validatePerPage(0));
        $this->assertEquals(5, ValidationUtils::validatePerPage(-10));
    }

    /** @test */
    public function it_clamps_per_page_to_maximum()
    {
        $this->assertEquals(100, ValidationUtils::validatePerPage(150));
        $this->assertEquals(100, ValidationUtils::validatePerPage(999));
        $this->assertEquals(100, ValidationUtils::validatePerPage(10000));
    }

    /** @test */
    public function it_validates_sort_by_with_allowed_fields()
    {
        $allowedFields = ['title', 'created_at', 'updated_at'];
        
        $this->assertEquals('title', ValidationUtils::validateSortBy('title', $allowedFields));
        $this->assertEquals('created_at', ValidationUtils::validateSortBy('created_at', $allowedFields));
        $this->assertEquals('updated_at', ValidationUtils::validateSortBy('updated_at', $allowedFields));
    }

    /** @test */
    public function it_returns_default_when_sort_by_invalid()
    {
        $allowedFields = ['title', 'created_at', 'updated_at'];
        
        // Campo no permitido debe devolver 'created_at'
        $this->assertEquals('created_at', ValidationUtils::validateSortBy('invalid_field', $allowedFields));
        $this->assertEquals('created_at', ValidationUtils::validateSortBy('id; DROP TABLE users;', $allowedFields));
    }

    /** @test */
    public function it_validates_sort_direction()
    {
        $this->assertEquals('asc', ValidationUtils::validateSortDirection('asc'));
        $this->assertEquals('desc', ValidationUtils::validateSortDirection('desc'));
        $this->assertEquals('asc', ValidationUtils::validateSortDirection('ASC'));
        $this->assertEquals('desc', ValidationUtils::validateSortDirection('DESC'));
    }

    /** @test */
    public function it_returns_default_direction_when_invalid()
    {
        $this->assertEquals('desc', ValidationUtils::validateSortDirection('invalid'));
        $this->assertEquals('desc', ValidationUtils::validateSortDirection('ascending'));
        $this->assertEquals('desc', ValidationUtils::validateSortDirection(''));
    }
}
