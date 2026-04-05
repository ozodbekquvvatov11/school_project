<?php

namespace App\Services\Staff;

use App\Models\ParentModel;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Parent Service
 * 
 * Handles business logic for parent operations including:
 * - Listing parents with search
 * - Creating, updating, and deleting parents
 * - Managing parent-student relationships
 * - User account management
 * 
 * @package App\Services\Staff
 */
class ParentService
{
    /**
     * Get a paginated list of parents with optional search.
     *
     * @param array $filters
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function list(array $filters = [])
    {
        return ParentModel::with(['user', 'students'])
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $search = $filters['search'];
                $q->where(function ($query) use ($search) {
                    $query->where('phone', 'like', "%{$search}%")
                        ->orWhere('occupation', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15);
    }

    /**
     * Create a new parent with user account and link children.
     *
     * @param array $data
     * @return ParentModel
     */
    public function create(array $data): ParentModel
    {
        return DB::transaction(function () use ($data) {
            // Create user account
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => 3,
                'is_active' => true,
            ]);

            // Create parent profile
            $parent = ParentModel::create([
                'user_id' => $user->id,
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'occupation' => $data['occupation'] ?? null,
                'relationship' => $data['relationship'] ?? 'Father',
            ]);

            // Link selected children
            if (!empty($data['student_ids']) && is_array($data['student_ids'])) {
                Student::whereIn('id', $data['student_ids'])
                    ->update(['parent_model_id' => $parent->id]);
            }

            return $parent;
        });
    }

    /**
     * Update an existing parent with user account and sync children.
     *
     * @param ParentModel $parent
     * @param array $data
     * @return ParentModel
     */
    public function update(ParentModel $parent, array $data): ParentModel
    {
        return DB::transaction(function () use ($parent, $data) {
            // Update parent profile
            $parent->update([
                'phone' => $data['phone'] ?? $parent->phone,
                'occupation' => $data['occupation'] ?? $parent->occupation,
                'address' => $data['address'] ?? $parent->address,
                'relationship' => $data['relationship'] ?? $parent->relationship,
            ]);

            // Update linked user account
            if ($parent->user) {
                $userData = [
                    'full_name' => $data['full_name'] ?? $parent->user->full_name,
                    'email' => $data['email'] ?? $parent->user->email,
                ];

                if (!empty($data['password'])) {
                    $userData['password'] = Hash::make($data['password']);
                }

                $parent->user->update($userData);
            }

            // Sync linked children
            if (isset($data['student_ids']) && is_array($data['student_ids'])) {
                // Unlink all current children
                Student::where('parent_model_id', $parent->id)->update(['parent_model_id' => null]);

                // Link newly selected children
                if (!empty($data['student_ids'])) {
                    Student::whereIn('id', $data['student_ids'])
                        ->update(['parent_model_id' => $parent->id]);
                }
            }

            return $parent;
        });
    }

    /**
     * Delete a parent and their associated user account.
     *
     * @param ParentModel $parent
     * @return void
     */
    public function delete(ParentModel $parent): void
    {
        DB::transaction(function () use ($parent) {
            // Unlink all children
            Student::where('parent_model_id', $parent->id)->update(['parent_model_id' => null]);

            if ($parent->user) {
                $parent->user->delete();
            }

            $parent->delete();
        });
    }
}