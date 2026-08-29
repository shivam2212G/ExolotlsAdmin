<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $primaryKey = 'transaction_id';

    public function getRouteKeyName(): string
    {
        return 'transaction_id';
    }

    protected $fillable = [
        'app_user_id',
        'title',
        'amount',
        'type',
        'category',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date' => 'date:Y-m-d',
        ];
    }

    public function appUser(): BelongsTo
    {
        return $this->belongsTo(AppUser::class, 'app_user_id', 'app_user_id');
    }
}
