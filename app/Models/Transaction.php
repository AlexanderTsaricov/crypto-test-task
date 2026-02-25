<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'money_change',
        'transaction_number',
        'user_id'
    ];

    protected $table = "transactions";

    protected function casts(): array
    {
        return [
            'money_change' => 'float',
            'transaction_number' => 'integer',
            'user_id' => 'integer'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
