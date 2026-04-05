<?php

namespace App\Services\Exam;

use App\Models\GradingRange;
use Illuminate\Validation\ValidationException;

/**
 * Grading Range Service
 * 
 * Handles business logic for grading range operations including:
 * - Listing grading ranges with filtering
 * - Creating, updating, and deleting grading ranges
 * - Validating percentage range overlaps
 * 
 * @package App\Services\Exam
 */
class GradingRangeService
{
    /**
     * Get a list of grading ranges with optional filtering.
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function list(array $filters = [])
    {
        return GradingRange::with('gradingScheme')
            ->when(isset($filters['grading_scheme_id']), fn($q) => $q->where('grading_scheme_id', $filters['grading_scheme_id']))
            ->orderBy('min_percentage', 'desc')
            ->get();
    }

    /**
     * Create a new grading range.
     *
     * @param array $data
     * @return GradingRange
     * @throws ValidationException
     */
    public function create(array $data): GradingRange
    {
        $this->validateOverlap($data['grading_scheme_id'], $data['min_percentage'], $data['max_percentage']);

        return GradingRange::create($data);
    }

    /**
     * Update an existing grading range.
     *
     * @param GradingRange $range
     * @param array $data
     * @return GradingRange
     * @throws ValidationException
     */
    public function update(GradingRange $range, array $data): GradingRange
    {
        // Check for overlap if percentages are being updated
        if (isset($data['min_percentage']) || isset($data['max_percentage'])) {
            $min = $data['min_percentage'] ?? $range->min_percentage;
            $max = $data['max_percentage'] ?? $range->max_percentage;
            $schemeId = $data['grading_scheme_id'] ?? $range->grading_scheme_id;

            $this->validateOverlap($schemeId, $min, $max, $range->id);
        }

        $range->update($data);

        return $range;
    }

    /**
     * Delete a grading range.
     *
     * @param GradingRange $range
     * @return void
     */
    public function delete(GradingRange $range): void
    {
        $range->delete();
    }

    /**
     * Validate that a percentage range does not overlap with existing ranges.
     *
     * @param int $schemeId
     * @param float $min
     * @param float $max
     * @param int|null $ignoreId
     * @return void
     * @throws ValidationException
     */
    private function validateOverlap(int $schemeId, float $min, float $max, ?int $ignoreId = null): void
    {
        $exists = GradingRange::where('grading_scheme_id', $schemeId)
            ->where(function ($query) use ($min, $max) {
                $query->whereBetween('min_percentage', [$min, $max])
                    ->orWhereBetween('max_percentage', [$min, $max])
                    ->orWhere(function ($q) use ($min, $max) {
                        $q->where('min_percentage', '<=', $min)
                            ->where('max_percentage', '>=', $max);
                    });
            })
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'min_percentage' => 'This percentage range overlaps with an existing grade.'
            ]);
        }
    }
}