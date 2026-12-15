<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipApplication extends Model
{
    use HasFactory;

    public const STATUSES = [
        'Draft',
        'Submitted',
        'Under Review',
        'Approved',
        'Rejected',
    ];

    protected $fillable = [
        'applicant_name',
        'scholarship_name',
        'provider',
        'amount',
        'deadline',
        'status',
        'notes',
    ];

    protected $casts = [
        'deadline' => 'date',
        'amount' => 'decimal:2',
    ];
}
