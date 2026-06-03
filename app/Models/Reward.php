<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
        'name',
        'category',
        'required_points',
        'description',
    ];

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }
}
