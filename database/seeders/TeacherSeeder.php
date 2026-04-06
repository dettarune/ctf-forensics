<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Budi Santoso, S.Pd', 'email' => 'budi@school.com', 'phone' => '081234567890', 'subject_id' => 1],
            ['name' => 'Siti Nurhaliza, S.Pd', 'email' => 'siti@school.com', 'phone' => '081234567891', 'subject_id' => 2],
            ['name' => 'Ahmad Fauzi, S.Pd', 'email' => 'ahmad@school.com', 'phone' => '081234567892', 'subject_id' => 3],
            ['name' => 'Dewi Lestari, S.Pd', 'email' => 'dewi@school.com', 'phone' => '081234567893', 'subject_id' => 4],
            ['name' => 'Rudi Hartono, S.Pd', 'email' => 'rudi@school.com', 'phone' => '081234567894', 'subject_id' => 5],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}