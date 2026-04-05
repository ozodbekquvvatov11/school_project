<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\TeacherFactory;

/**
 * Teacher Model
 * 
 * Represents teacher records in the school system.
 * 
 * @package App\Models
 */
class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'phone',
        'qualification',
        'joining_date',
        'status',
        'avatar',
        'address',
        'bio',
        'subjects',
        'classes_taught',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'joining_date' => 'date',
        'subjects' => 'array',
        'classes_taught' => 'array',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Database\Factories\TeacherFactory
     */
    protected static function newFactory()
    {
        return TeacherFactory::new();
    }

    /**
     * Get the user account associated with this teacher.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}