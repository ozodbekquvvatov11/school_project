<?php

namespace App\Services\Exam;

use App\Models\Exam;
use App\Models\Student;
use App\Models\ExamScore;
use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class ExamScoreService
{
        public function list(array $filters = [], ?User $user = null): LengthAwarePaginator
    {
        $query = ExamScore::with(['exam.schoolClass', 'student.user', 'subject']);
        
        if ($user && $user->role_id === 4) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $query->where('student_id', $student->id);
            } else {
                return ExamScore::query()->whereRaw('1=0')->paginate(20);
            }
        }
        
        if ($user && $user->role_id === 3) {
            $parent = ParentModel::where('user_id', $user->id)->first();
            if ($parent) {
                $childIds = Student::where('parent_model_id', $parent->id)->pluck('id');
                if ($childIds->isNotEmpty()) {
                    $query->whereIn('student_id', $childIds);
                } else {
                    return ExamScore::query()->whereRaw('1=0')->paginate(20);
                }
            } else {
                return ExamScore::query()->whereRaw('1=0')->paginate(20);
            }
        }
        
        if (!empty($filters['student_id'])) {
            $query->where('student_id', $filters['student_id']);
        }
        
        if (!empty($filters['exam_id'])) {
            $query->where('exam_id', $filters['exam_id']);
        }
        
        if (!empty($filters['school_class_id'])) {
            $query->whereHas('exam', fn($e) => $e->where('school_class_id', $filters['school_class_id']));
        }
        
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('student', fn($s) => $s->where('full_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('full_name', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")));
            });
        }
        
        return $query->latest()->paginate(20);
    }

    public function submitScore(array $data, int $graderId): ExamScore
    {
        $exam = Exam::findOrFail($data['exam_id']);

        if ($data['score'] > $exam->total_marks) {
            throw ValidationException::withMessages([
                'score' => "Marks cannot exceed {$exam->total_marks}."
            ]);
        }

        return ExamScore::updateOrCreate(
            [
                'exam_id' => $data['exam_id'],
                'student_id' => $data['student_id'],
            ],
            [
                'score' => $data['score'],
                'teacher_remarks' => $data['teacher_remarks'] ?? null,
                'graded_by' => $graderId,
            ]
        );
    }

    public function bulkUpload(int $examId, array $scoresData, int $graderId): array
    {
        $exam = Exam::findOrFail($examId);
        $results = ['success' => 0, 'failed' => 0, 'errors' => []];

        DB::transaction(function () use ($exam, $scoresData, $graderId, &$results) {
            foreach ($scoresData as $index => $data) {
                try {
                    if (!isset($data['obtained_marks']) || $data['obtained_marks'] === '') {
                        $results['failed']++;
                        $results['errors'][] = "Row " . ($index + 1) . ": Missing marks";
                        continue;
                    }

                    if ($data['obtained_marks'] > $exam->total_marks) {
                        $results['failed']++;
                        $results['errors'][] = "Row " . ($index + 1) . ": Marks exceed total ({$exam->total_marks})";
                        continue;
                    }

                    ExamScore::updateOrCreate(
                        [
                            'exam_id' => $exam->id,
                            'student_id' => $data['student_id'],
                        ],
                        [
                            'score' => $data['obtained_marks'],
                            'teacher_remarks' => $data['remarks'] ?? null,
                            'graded_by' => $graderId,
                        ]
                    );
                    
                    $results['success']++;
                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = "Row " . ($index + 1) . ": " . $e->getMessage();
                }
            }
        });
        
        return $results;
    }

    public function generateReport(int $examId, ?User $user = null): array
    {
        $exam = Exam::findOrFail($examId);
        $query = ExamScore::where('exam_id', $examId)->with('student.user', 'subject');
        
        if ($user && $user->role_id === 4) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $query->where('student_id', $student->id);
            } else {
                return ['message' => 'No student record found for this user.'];
            }
        } elseif ($user && $user->role_id === 3) {
            $parent = ParentModel::where('user_id', $user->id)->first();
            if ($parent) {
                $childIds = Student::where('parent_model_id', $parent->id)->pluck('id');
                if ($childIds->isEmpty()) {
                    return ['message' => 'No children found for this parent.'];
                }
                $query->whereIn('student_id', $childIds);
            } else {
                return ['message' => 'Parent record not found.'];
            }
        }
        
        $scores = $query->get();

        if ($scores->isEmpty()) {
            return ['message' => 'No scores found for this exam.'];
        }

        $passingScore = $exam->total_marks * 0.40;
        $passedCount = $scores->where('score', '>=', $passingScore)->count();

        $report = [
            'exam_info' => [
                'title' => $exam->name,
                'date' => $exam->date,
                'total_marks' => $exam->total_marks,
            ],
            'statistics' => [
                'total_students' => $scores->count(),
                'average_score' => round($scores->avg('score'), 2),
                'highest_score' => $scores->max('score'),
                'lowest_score' => $scores->min('score'),
                'pass_percentage' => $scores->count() > 0 ? round(($passedCount / $scores->count()) * 100, 2) . '%' : '0%',
            ],
        ];
        
        if ($user && $user->role_id === 4 && $scores->isNotEmpty()) {
            $myScore = $scores->first();
            $report['my_score'] = [
                'obtained_marks' => $myScore->score,
                'percentage' => round(($myScore->score / $exam->total_marks) * 100, 2) . '%',
                'grade' => $this->calculateGrade($myScore->score, $exam->total_marks),
                'status' => $myScore->score >= $passingScore ? 'PASS' : 'FAIL',
            ];
        }
        
        if ($user && $user->role_id === 3) {
            $report['children_scores'] = $scores->groupBy('student_id')->map(fn($childScores) => [
                'student_name' => $childScores->first()->student->full_name ?? 'Unknown',
                'total_score' => $childScores->sum('score'),
                'average_percentage' => round($childScores->avg(fn($s) => ($s->score / $exam->total_marks) * 100), 2) . '%',
                'subjects' => $childScores->map(fn($s) => [
                    'subject' => $s->subject->name ?? 'General',
                    'obtained_marks' => $s->score,
                    'percentage' => round(($s->score / $exam->total_marks) * 100, 2) . '%',
                    'grade' => $this->calculateGrade($s->score, $exam->total_marks),
                ])
            ]);
        } else {
            $report['scores'] = $scores->map(fn($s) => [
                'student_name' => $s->student->full_name ?? 'Unknown',
                'obtained_marks' => $s->score,
                'percentage' => round(($s->score / $exam->total_marks) * 100, 2) . '%',
                'grade' => $this->calculateGrade($s->score, $exam->total_marks),
                'status' => $s->score >= $passingScore ? 'PASS' : 'FAIL',
            ]);
        }

        return $report;
    }

    private function calculateGrade(float $score, float $total): string
    {
        if ($total == 0) return 'N/A';
        
        $percent = ($score / $total) * 100;
        
        return match (true) {
            $percent >= 90 => 'A+',
            $percent >= 80 => 'A',
            $percent >= 70 => 'B',
            $percent >= 60 => 'C',
            $percent >= 50 => 'D',
            default => 'F',
        };
    }
}