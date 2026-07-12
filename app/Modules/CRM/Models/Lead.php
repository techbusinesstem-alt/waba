<?php

declare(strict_types=1);

namespace App\Modules\CRM\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Lead extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'leads';

    protected $fillable = [
        'uuid',
        'lead_no',
        'company_name',
        'contact_person',
        'mobile',
        'email',
        'address',
        'city',
        'state',
        'country',
        'source',
        'status',
        'expected_value',
        'assigned_to',
        'next_followup',
        'remarks',
    ];

    protected $casts = [
        'next_followup' => 'date',
        'expected_value' => 'decimal:2',
    ];

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function followUps()
    {
        return $this->hasMany(LeadFollowUp::class);
    }
}
