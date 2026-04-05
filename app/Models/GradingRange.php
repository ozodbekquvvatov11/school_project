<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Grading Range Model
 * 
 * Represents the percentage ranges and corresponding grades within a grading scheme.
 * 
 * @package App\Models
 */
class GradingRange extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'grading_scheme_id',
        'grade_name',
        'min_percentage',
        'max_percentage',
        'grade_points',
        'remarks',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'min_percentage' => 'float',
        'max_percentage' => 'float',
        'grade_points' => 'float',
    ];

    /**
     * Get the grading scheme associated with this range.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function gradingScheme()
    {
        return $this->belongsTo(GradingScheme::class);
    }
}