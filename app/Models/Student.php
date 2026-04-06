<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- PENTING
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory; // <--- PENTING

    protected $fillable = [
        'nama',
        'email',
        'address',
        'gender',
        'birthday',
        'classroom_id',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}