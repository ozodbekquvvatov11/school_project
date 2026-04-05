<?php

namespace App\Services\Curriculum;

use App\Models\ClassSubjectTeacher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Class Subject Teacher Service
 * 
 * Handles business logic for class-subject-teacher assignments including:
 * - Listing assignments with search and filters
 * - Creating, updating, and removing assignments
 * - Workload validation
 * - Bulk assignment operations
 * 
 * @package App\Services\Curriculum
 */
class ClassSubjectTeacherService
{
    /**
     * Maximum teaching hours per week limit.
     */
    protected const MAX_HOURS_PER_WEEK = 40;

    /**
     * Get a paginated list of assignments with optional filters.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $query = ClassSubjectTeacher::with(['schoolClass', 'section', 'subject', 'teacher.user']);
        
        if (isset($filters['teacher_id'])) {
            $query->where('teacher_id', $filters['teacher_id']);
        }
        
        if (isset($filters['school_class_id'])) {
            $query->where('school_class_id', $filters['school_class_id']);
        }
        
        if (isset($filters['academic_year_id'])) {
            $query->where('academic_year_id', $filters['academic_year_id']);
        }
        
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->whereHas('subject', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%");
                })->orWhereHas('teacher.user', function($tq) use ($search) {
                    $tq->where('full_name', 'like', "%{$search}%");
                })->orWhereHas('schoolClass', function($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                });
            });
        }
        
        $perPage = $filters['per_page'] ?? 20;
        
        return $query->latest('id')->paginate($perPage);
    }

    /**
     * Assign a teacher to a subject for a specific class.
     *
     * @param array $data
     * @return ClassSubjectTeacher
     * @throws ValidationException
     */
    public function assign(array $data): ClassSubjectTeacher
    {
        $existingAssignment = ClassSubjectTeacher::where('school_class_id', $data['school_class_id'])
            ->where('section_id', $data['section_id'] ?? null)
            ->where('subject_id', $data['subject_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->first();

        if ($existingAssignment) {
            if ($existingAssignment->teacher_id == $data['teacher_id']) {
                throw ValidationException::withMessages([
                    'subject_id' => ['This subject is already assigned to the same teacher for this class and section.']
                ]);
            }
            
            $existingAssignment->update([
                'teacher_id' => $data['teacher_id'],
                'teaching_hours_per_week' => $data['teaching_hours_per_week'] ?? 5,
                'is_primary_teacher' => $data['is_primary_teacher'] ?? false,
            ]);
            
            return $existingAssignment;
        }

        $hours = isset($data['teaching_hours_per_week']) ? (int)$data['teaching_hours_per_week'] : 5;
        
        $this->validateWorkload($data['teacher_id'], $hours, null);

        return ClassSubjectTeacher::create([
            'school_class_id' => $data['school_class_id'],
            'section_id' => $data['section_id'] ?? null,
            'subject_id' => $data['subject_id'],
            'teacher_id' => $data['teacher_id'],
            'academic_year_id' => $data['academic_year_id'],
            'teaching_hours_per_week' => $hours,
            'is_primary_teacher' => $data['is_primary_teacher'] ?? false,
        ]);
    }

    /**
     * Update an existing assignment.
     *
     * @param ClassSubjectTeacher $assignment
     * @param array $data
     * @return ClassSubjectTeacher
     * @throws ValidationException
     */
    public function update(ClassSubjectTeacher $assignment, array $data): ClassSubjectTeacher
    {
        $newHours = isset($data['teaching_hours_per_week'])
            ? (int)$data['teaching_hours_per_week']
            : (int)$assignment->teaching_hours_per_week;
        
        if ($newHours < 1) {
            throw ValidationException::withMessages([
                'teaching_hours_per_week' => ['Teaching hours must be at least 1 hour per week.']
            ]);
        }
        
        if ($newHours > self::MAX_HOURS_PER_WEEK) {
            throw ValidationException::withMessages([
                'teaching_hours_per_week' => ['Teaching hours cannot exceed ' . self::MAX_HOURS_PER_WEEK . ' hours per week.']
            ]);
        }

        $newTeacherId = isset($data['teacher_id']) ? $data['teacher_id'] : $assignment->teacher_id;
        
        $existingAssignment = ClassSubjectTeacher::where('school_class_id', $data['school_class_id'] ?? $assignment->school_class_id)
            ->where('section_id', $data['section_id'] ?? $assignment->section_id)
            ->where('subject_id', $data['subject_id'] ?? $assignment->subject_id)
            ->where('academic_year_id', $data['academic_year_id'] ?? $assignment->academic_year_id)
            ->where('id', '!=', $assignment->id)
            ->first();
        
        if ($existingAssignment) {
            if ($existingAssignment->teacher_id == $newTeacherId) {
                throw ValidationException::withMessages([
                    'subject_id' => ['This subject is already assigned to this teacher for this class and section.']
                ]);
            }
            
            $existingAssignment->update([
                'teacher_id' => $newTeacherId,
                'teaching_hours_per_week' => $newHours,
                'is_primary_teacher' => $data['is_primary_teacher'] ?? $assignment->is_primary_teacher,
            ]);
            
            $assignment->delete();
            
            return $existingAssignment->fresh();
        }

        if ($newTeacherId != $assignment->teacher_id || $newHours != $assignment->teaching_hours_per_week) {
            $this->validateWorkload($newTeacherId, $newHours, $assignment->id);
        }

        $assignment->update($data);

        return $assignment->fresh();
    }

    /**
     * Get teacher current workload.
     *
     * @param int $teacherId
     * @param int|null $academicYearId
     * @param int|null $excludeAssignmentId
     * @return array
     */
    public function getTeacherWorkload(int $teacherId, ?int $academicYearId = null, ?int $excludeAssignmentId = null): array
    {
        $query = ClassSubjectTeacher::where('teacher_id', $teacherId);
        
        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }
        
        if ($excludeAssignmentId) {
            $query->where('id', '!=', $excludeAssignmentId);
        }
        
        $totalHours = (int)$query->sum('teaching_hours_per_week');
        $assignments = $query->with(['schoolClass', 'section', 'subject'])->get();
        
        return [
            'total_hours' => $totalHours,
            'max_hours' => self::MAX_HOURS_PER_WEEK,
            'remaining_hours' => max(0, self::MAX_HOURS_PER_WEEK - $totalHours),
            'assignments' => $assignments,
            'is_overloaded' => $totalHours > self::MAX_HOURS_PER_WEEK
        ];
    }

    /**
     * Validate teacher workload does not exceed maximum hours.
     *
     * @param int $teacherId
     * @param int $newHours
     * @param int|null $ignoreId
     * @return void
     * @throws ValidationException
     */
    protected function validateWorkload(int $teacherId, int $newHours, ?int $ignoreId = null): void
    {
        if ($newHours <= 0) {
            throw ValidationException::withMessages([
                'teaching_hours_per_week' => ['Teaching hours must be greater than 0.']
            ]);
        }
        
        if ($newHours > self::MAX_HOURS_PER_WEEK) {
            throw ValidationException::withMessages([
                'teaching_hours_per_week' => ['Individual assignment cannot exceed ' . self::MAX_HOURS_PER_WEEK . ' hours per week.']
            ]);
        }
        
        $currentLoad = (int) ClassSubjectTeacher::where('teacher_id', $teacherId)
            ->when($ignoreId, function($q) use ($ignoreId) {
                return $q->where('id', '!=', $ignoreId);
            })
            ->sum('teaching_hours_per_week');

        $requestedTotal = $currentLoad + $newHours;

        if ($requestedTotal > self::MAX_HOURS_PER_WEEK) {
            throw ValidationException::withMessages([
                'teacher_id' => [
                    "Workload exceeds " . self::MAX_HOURS_PER_WEEK . "h limit. " .
                    "Current total: {$currentLoad}h. Adding {$newHours}h would total {$requestedTotal}h. " .
                    "Maximum allowed is " . self::MAX_HOURS_PER_WEEK . "h."
                ]
            ]);
        }
    }

    /**
     * Remove an assignment.
     *
     * @param ClassSubjectTeacher $assignment
     * @return bool
     */
    public function remove(ClassSubjectTeacher $assignment): bool
    {
        return (bool) $assignment->delete();
    }

    /**
     * Bulk assign multiple subjects to a teacher for a class.
     *
     * @param array $data
     * @return array
     * @throws ValidationException
     */
    public function bulkAssign(array $data): array
    {
        $results = [
            'success' => [],
            'failed' => []
        ];
        
        DB::transaction(function () use ($data, &$results) {
            foreach ($data['subject_ids'] as $subjectId) {
                try {
                    $assignment = $this->assign([
                        'school_class_id' => $data['class_id'],
                        'section_id' => $data['section_id'] ?? null,
                        'subject_id' => $subjectId,
                        'teacher_id' => $data['teacher_id'],
                        'academic_year_id' => $data['academic_year_id'],
                        'teaching_hours_per_week' => $data['teaching_hours_per_week'] ?? 5,
                        'is_primary_teacher' => $data['is_primary_teacher'] ?? false,
                    ]);
                    
                    $results['success'][] = $subjectId;
                } catch (ValidationException $e) {
                    $results['failed'][] = [
                        'subject_id' => $subjectId,
                        'error' => $e->getMessage()
                    ];
                }
            }
        });
        
        return $results;
    }

    /**
     * Get assignments for a specific teacher.
     *
     * @param int $teacherId
     * @param int|null $academicYearId
     * @return LengthAwarePaginator
     */
    public function getTeacherAssignments(int $teacherId, ?int $academicYearId = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = ClassSubjectTeacher::with(['schoolClass', 'section', 'subject'])
            ->where('teacher_id', $teacherId);
        
        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }
        
        return $query->paginate($perPage);
    }

    /**
     * Check if a teacher is available for a subject in a class.
     *
     * @param int $teacherId
     * @param int $classId
     * @param int $subjectId
     * @param int|null $academicYearId
     * @param int|null $excludeId
     * @return bool
     */
    public function isTeacherAvailable(int $teacherId, int $classId, int $subjectId, ?int $academicYearId = null, ?int $excludeId = null): bool
    {
        $query = ClassSubjectTeacher::where('teacher_id', $teacherId)
            ->where('school_class_id', $classId)
            ->where('subject_id', $subjectId);
        
        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return !$query->exists();
    }
}