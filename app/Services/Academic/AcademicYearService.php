<?php

namespace App\Services\Academic;

use App\Models\AcademicYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Academic Year Service
 * 
 * Handles business logic for academic year operations including:
 * - Listing academic years with pagination
 * - Creating and updating academic years
 * - Managing current year status
 * - Filtering by status
 * 
 * @package App\Services\Academic
 */
class AcademicYearService
{
    /**
     * Get a paginated list of all academic years.
     *
     * @return LengthAwarePaginator
     */
    public function list(): LengthAwarePaginator
    {
        return AcademicYear::orderBy('start_date', 'desc')->paginate(10);
    }

    /**
     * Create a new academic year.
     *
     * @param array $data
     * @return AcademicYear
     */
    public function create(array $data): AcademicYear
    {
        return DB::transaction(function () use ($data) {
            // If the new year is marked as current, reset all other years
            if (!empty($data['is_current']) && $data['is_current'] === true) {
                AcademicYear::query()->update(['is_current' => false]);
            }

            return AcademicYear::create($data);
        });
    }

    /**
     * Update an existing academic year.
     *
     * @param AcademicYear $year
     * @param array $data
     * @return AcademicYear
     */
    public function update(AcademicYear $year, array $data): AcademicYear
    {
        return DB::transaction(function () use ($year, $data) {
            // If updating to current, reset all other years
            if (!empty($data['is_current']) && $data['is_current'] === true) {
                AcademicYear::where('id', '!=', $year->id)->update(['is_current' => false]);
            }

            $year->update($data);

            return $year;
        });
    }

    /**
     * Get an academic year by ID.
     *
     * @param int $id
     * @return AcademicYear|null
     */
    public function getById(int $id): ?AcademicYear
    {
        return AcademicYear::find($id);
    }

    /**
     * Delete an academic year.
     *
     * @param AcademicYear $year
     * @return bool
     */
    public function delete(AcademicYear $year): bool
    {
        return $year->delete();
    }

    /**
     * Filter academic years by active status.
     *
     * @param bool $isActive
     * @return LengthAwarePaginator
     */
    public function filterByStatus(bool $isActive): LengthAwarePaginator
    {
        return AcademicYear::where('is_active', $isActive)
            ->orderBy('start_date', 'desc')
            ->paginate(10);
    }

    /**
     * Get the current active academic year.
     *
     * @return AcademicYear|null
     */
    public function getCurrentYear(): ?AcademicYear
    {
        return AcademicYear::where('is_current', true)->first();
    }
}