<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Student Model
 * 
 * Represents student records in the school system.
 * 
 * @package App\Models
 */
class Student extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'school_class_id',
        'section_id',
        'parent_model_id',
        'gender',
        'birth_date',
        'phone',
        'address',
        'avatar',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Database\Factories\StudentFactory
     */
    protected static function newFactory()
    {
        return StudentFactory::new();
    }

    /**
     * Get the user account associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parent associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parentModel()
    {
        return $this->belongsTo(ParentModel::class, 'parent_model_id');
    }

    /**
     * Get the school class associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    /**
     * Get the section associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Get the documents associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }

    /**
     * Get the remarks associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function remarks()
    {
        return $this->hasMany(StudentRemark::class);
    }

    /**
     * Get the behavior records associated with this student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function behaviorRecords()
    {
        return $this->hasMany(BehaviorRecord::class);
    }
}