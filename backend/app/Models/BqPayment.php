<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BqPayment extends Model
{
    public const METHODS = ['bkash', 'nagad', 'rocket', 'cod', 'bank'];

    public const STATUSES = ['pending', 'verified', 'rejected'];

    protected $table = 'bq_payments';

    protected $fillable = [
        'enrollment_id', 'method', 'txn_id', 'amount', 'status', 'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(BqEnrollment::class, 'enrollment_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }
}
