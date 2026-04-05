<?php

namespace App\Policies\Student;

use App\Models\User;
use App\Models\StudentDocument;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Student Document Policy
 * 
 * Defines authorization rules for student document operations.
 * Administrators have full access; parents can view their children's documents;
 * students can view their own documents; teachers can view documents of students
 * in their classes.
 * 
 * @package App\Policies\Student
 */
class StudentDocumentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators are automatically granted all permissions.
     *
     * @param User $user
     * @param string $ability
     * @return bool|null
     */
    public function before(User $user, $ability)
    {
        if ($user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view a specific document.
     *
     * @param User $user
     * @param StudentDocument $document
     * @return bool
     */
    public function view(User $user, StudentDocument $document): bool
    {
        // Students can view their own documents
        if ($user->role_id === 4) {
            return $user->id === $document->student->user_id;
        }

        // Parents can view their children's documents
        if ($user->role_id === 3) {
            return $user->parentProfile->id === $document->student->parent_model_id;
        }

        // Teachers can view documents of students in their classes
        if ($user->role_id === 2) {
            return $user->teacher->classes()
                ->where('school_class_id', $document->student->school_class_id)
                ->exists();
        }

        return false;
    }

    /**
     * Determine if the user can create documents.
     * Administrators, parents, and students can upload documents.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array($user->role_id, [1, 3, 4]);
    }
}