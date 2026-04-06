<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- PENTING
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory; // <--- PENTING

    protected $fillable = ['name', 'email', 'phone', 'address'];

    public function subject()
    {
        return $this->hasOne(Subject::class);
    }
}