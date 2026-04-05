<?php

namespace App\Services\Academic;

use App\Models\Section;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Section Service
 * 
 * Handles business logic for section operations including:
 * - Listing sections with filtering by class and status
 * - Creating, updating, and deleting sections
 * - Loading related data (school class, teacher, student count)
 * 
 * @package App\Services\Academic
 */
class SectionService
{
    /**
     * Get a paginated list of sections with optional filtering.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return Section::withCount('students')
            ->with(['schoolClass', 'teacher.user'])
            ->when(isset($filters['school_class_id']), function ($query) use ($filters) {
                $query->where('school_class_id', $filters['school_class_id']);
            })
            ->when(isset($filters['is_active']), function ($query) use ($filters) {
                $query->where('is_active', $filters['is_active']);
            })
            ->orderBy('name', 'asc')
            ->paginate(15);
    }

    /**
     * Create a new section.
     *
     * @param array $data
     * @return Section
     */
    public function create(array $data): Section
    {
        return Section::create($data);
    }

    /**
     * Update an existing section.
     *
     * @param Section $section
     * @param array $data
     * @return Section
     */
    public function update(Section $section, array $data): Section
    {
        $section->update($data);

        return $section;
    }

    /**
     * Delete a section.
     *
     * @param Section $section
     * @return void
     */
    public function delete(Section $section): void
    {
        $section->delete();
    }
}