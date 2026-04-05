<?php

namespace App\Services\Exam;

use App\Models\GradingScheme;
use Illuminate\Validation\ValidationException;

/**
 * Grading Scheme Service
 * 
 * Handles business logic for grading scheme operations including:
 * - Listing grading schemes with filters
 * - Creating, updating, and deleting grading schemes
 * - Managing relationships with grading ranges
 * 
 * @package App\Services\Exam
 */
class GradingSchemeService
{
    /**
     * Get a list of grading schemes with optional filters.
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function list(array $filters = [])
    {
        return GradingScheme::query()
            ->when(isset($filters['is_active']), fn($q) => $q->where('is_active', $filters['is_active']))
            ->withCount('ranges')
            ->orderBy('name')
            ->get();
    }

    /**
     * Create a new grading scheme.
     *
     * @param array $data
     * @return GradingScheme
     */
    public function create(array $data): GradingScheme
    {
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        return GradingScheme::forceCreate($data);
    }

    /**
     * Update an existing grading scheme.
     *
     * @param GradingScheme $scheme
     * @param array $data
     * @return GradingScheme
     */
    public function update(GradingScheme $scheme, array $data): GradingScheme
    {
        $scheme->forceFill($data)->save();

        return $scheme;
    }

    /**
     * Delete a grading scheme.
     * Prevents deletion if the scheme has associated grading ranges.
     *
     * @param GradingScheme $scheme
     * @return void
     * @throws ValidationException
     */
    public function delete(GradingScheme $scheme): void
    {
        if ($scheme->ranges()->exists()) {
            throw ValidationException::withMessages([
                'id' => 'Cannot delete scheme with active grading ranges. Delete ranges first.'
            ]);
        }

        $scheme->delete();
    }
}