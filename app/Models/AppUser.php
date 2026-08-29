<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppUser extends Model
{
    protected $table = 'app_users';

    protected $primaryKey = 'app_user_id';

    public $timestamps = true;

    protected $fillable = [
        'app_user_id',
        'app_user_name',
        'email',
        'password',
        'api_token',
    ];

    protected $hidden = [
        'password',
        'api_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'app_user_id', 'app_user_id');
    }
}
