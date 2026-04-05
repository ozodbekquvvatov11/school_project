<?php

namespace App\Services\Curriculum;

use App\Models\Subject;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Subject Service
 * 
 * Handles business logic for subject operations including:
 * - Listing subjects with search and filters
 * - Creating, updating, and deleting subjects
 * 
 * @package App\Services\Curriculum
 */
class SubjectService
{
    /**
     * Get a paginated list of subjects with optional filters.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return Subject::query()
            ->when(isset($filters['search']), function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('code', 'like', '%' . $filters['search'] . '%');
            })
            ->when(isset($filters['type']), fn($q) => $q->where('type', $filters['type']))
            ->when(isset($filters['is_active']), fn($q) => $q->where('is_active', $filters['is_active']))
            ->orderBy('name')
            ->paginate(15);
    }

    /**
     * Create a new subject.
     *
     * @param array $data
     * @return Subject
     */
    public function create(array $data): Subject
    {
        return Subject::create($data);
    }

    /**
     * Update an existing subject.
     *
     * @param Subject $subject
     * @param array $data
     * @return Subject
     */
    public function update(Subject $subject, array $data): Subject
    {
        $subject->update($data);

        return $subject;
    }

    /**
     * Delete a subject.
     *
     * @param Subject $subject
     * @return void
     */
    public function delete(Subject $subject): void
    {
        $subject->delete();
    }
}