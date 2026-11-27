<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'staff_no',
        'name',
        'email',
        'phone',
        'ic_passport',
        'birthday',
        'gender',
        'marital_status',
        'race',
        'religion',
        'nationality',
        'department',
        'position',
        'job_grade',
        'category',
        'employment_status',
        'date_join',
        'supervisor_staff_no',
        'campus',
        'epf_number',
        'socso_number',
        'income_tax_number',
        'can_access_hepa',
        'can_access_admin',
        'can_lecture',
    ];

    protected function casts(): array
    {
        return [
            'birthday' => 'date',
            'date_join' => 'date',
            'can_access_hepa' => 'boolean',
            'can_access_admin' => 'boolean',
            'can_lecture' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
