<?php

namespace App\Policies\Tracking;

use App\Models\User;
use App\Models\BehaviorRecord;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Behavior Record Policy
 * 
 * Defines authorization rules for behavior record operations.
 * Administrators and teachers have full access; students can view their own records;
 * parents can view their children's records.
 * 
 * @package App\Policies\Tracking
 */
class BehaviorRecordPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any behavior records.
     * Administrators and teachers can view behavior records.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view a specific behavior record.
     *
     * @param User $user
     * @param BehaviorRecord $record
     * @return bool
     */
    public function view(User $user, BehaviorRecord $record): bool
    {
        $roleId = (int) $user->role_id;
        $userId = (int) $user->id;

        // Administrators and teachers can view any behavior record
        if (in_array($roleId, [1, 2])) {
            return true;
        }

        // Students can view their own behavior records
        if ($roleId === 4 && $record->student) {
            return (int)$record->student->user_id === $userId;
        }

        // Parents can view their children's behavior records
        if ($roleId === 3 && $record->student && $record->student->parent_model_id) {
            return \App\Models\ParentModel::where('id', $record->student->parent_model_id)
                ->where('user_id', $userId)
                ->exists();
        }

        return false;
    }

    /**
     * Determine if the user can create behavior records.
     * Administrators and teachers can create behavior records.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can update a behavior record.
     * Administrators and teachers can update behavior records.
     *
     * @param User $user
     * @param BehaviorRecord $record
     * @return bool
     */
    public function update(User $user, BehaviorRecord $record): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can delete a behavior record.
     * Administrators and teachers can delete behavior records.
     *
     * @param User $user
     * @param BehaviorRecord $record
     * @return bool
     */
    public function delete(User $user, BehaviorRecord $record): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }
}