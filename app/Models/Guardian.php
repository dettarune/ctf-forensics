<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- PENTING
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    use HasFactory; // <--- PENTING

    protected $fillable = ['name', 'job', 'phone', 'email'];
}