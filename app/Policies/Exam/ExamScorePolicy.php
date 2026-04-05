<?php

namespace App\Policies\Exam;

use App\Models\User;
use App\Models\ExamScore;
use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExamScorePolicy
{
    use HandlesAuthorization;

    public function before(User $user)
    {
        if ($user->role_id === 1) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role_id, [1, 2, 3, 4]);
    }

    public function view(User $user, ExamScore $examScore): bool
    {
        if (in_array($user->role_id, [1, 2])) {
            return true;
        }
        
        if ($user->role_id === 4) {
            $student = Student::where('user_id', $user->id)->first();
            return $student && $student->id === $examScore->student_id;
        }
        
        if ($user->role_id === 3) {
            $parent = ParentModel::where('user_id', $user->id)->first();
            if ($parent) {
                $childIds = Student::where('parent_model_id', $parent->id)->pluck('id');
                return $childIds->contains($examScore->student_id);
            }
            return false;
        }
        
        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    public function update(User $user, ExamScore $score): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    public function delete(User $user, ExamScore $score): bool
    {
        return $user->role_id === 1;
    }
}