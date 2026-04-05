<?php

namespace App\Services\Academic;

use App\Models\SchoolClass;
use Illuminate\Support\Str;
use App\Models\AcademicYear;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * School Class Service
 * 
 * Handles business logic for school class operations including:
 * - Listing classes with search and pagination
 * - Creating and updating classes with automatic slug generation
 * - Managing academic year assignment
 * - Deleting classes
 * 
 * @package App\Services\Academic
 */
class SchoolClassService
{
    /**
     * Get a paginated list of school classes with optional search.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return SchoolClass::withCount('sections')
            ->with(['academicYear'])
            ->when(isset($filters['search']), function (Builder $query) use ($filters) {
                $search = $filters['search'];
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Create a new school class.
     * Automatically assigns the current academic year if not provided.
     * Automatically generates a slug from the class name.
     *
     * @param array $data
     * @return SchoolClass
     */
    public function create(array $data): SchoolClass
    {
        // Assign current academic year if not provided
        if (empty($data['academic_year_id'])) {
            $currentYear = $this->getCurrentAcademicYear();

            if ($currentYear) {
                $data['academic_year_id'] = $currentYear->id;
            }
        }

        // Generate slug from name if not provided
        if (empty($data['slug']) && isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        return SchoolClass::create($data);
    }

    /**
     * Update an existing school class.
     * Regenerates slug if the name has changed.
     *
     * @param SchoolClass $schoolClass
     * @param array $data
     * @return SchoolClass
     */
    public function update(SchoolClass $schoolClass, array $data): SchoolClass
    {
        if (isset($data['name']) && $data['name'] !== $schoolClass->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $schoolClass->id);
        }

        $schoolClass->update($data);

        return $schoolClass;
    }

    /**
     * Delete a school class.
     *
     * @param SchoolClass $schoolClass
     * @return void
     */
    public function delete(SchoolClass $schoolClass): void
    {
        $schoolClass->delete();
    }

    /**
     * Generate a unique slug for a class name.
     *
     * @param string $name
     * @param int|null $exceptId
     * @return string
     */
    protected function generateUniqueSlug(string $name, ?int $exceptId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (SchoolClass::where('slug', $slug)
            ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get the current active academic year.
     *
     * @return AcademicYear|null
     */
    protected function getCurrentAcademicYear(): ?AcademicYear
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        if (!$currentYear) {
            $currentYear = AcademicYear::where('is_active', true)
                ->orderBy('start_date', 'desc')
                ->first();
        }

        return $currentYear;
    }
}