<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CovidTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fname',
        'cnic',
        'phone',
        'email',
        'address',
        'test_date',
        'symptoms',
        'hospital',
        'cnic_image',
         'status'
    ];

    // Relation to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

