<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // 🧩 Allow these fields to be mass assignable (for insert/update)
    protected $fillable = [
        'name',
        'student_id',
        'phone',
        'email',
        'batch',
        'course',
        'password',
    ];
}
