<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'age',
        'department',
        'address',
        'image',
    ];

    /**
     * A student belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}