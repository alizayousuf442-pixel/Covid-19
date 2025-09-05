<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccineRegister extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id',    
        'fname',
        'lname',
        'cnic_image',
        'cnic',
        'age',
        'location',
       'vaccine',
        'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
