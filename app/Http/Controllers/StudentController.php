<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
            [
                'name'  => 'Wahyudi',
                'major' => 'Informatics',
                'age'   => 22,
                'course' => ['pemrograman web', 'database', 'cloud computing'],
            ],
            [
                'name'  => 'siti',
                'major' => 'sistem informasi',
                'age'   => 21,
                'course' => ['UI/UX Design', 'Manajemen proyek', 'IoT'],
            ],
        ];
        return view('students.index', compact('students'));
    }
}
