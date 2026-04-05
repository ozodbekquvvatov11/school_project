<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Section Model
 * 
 * Represents a section within a class (e.g., Class A, Section B).
 * 
 * @package App\Models
 */
class Section extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'capacity',
        'is_active',
        'school_class_id',
        'teacher_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the school class associated with this section.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Get the students enrolled in this section.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'section_id', 'id');
    }

    /**
     * Get the teacher assigned to this section.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * Get the current number of students in this section.
     *
     * @return int
     */
    public function currentCount(): int
    {
        return $this->students()->count();
    }

    /**
     * Determine if the section is at full capacity.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function isFull(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->currentCount() >= $this->capacity,
        );
    }
}