<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DateTime;

class PegawaiController extends Controller
{
    public function index()
    {
        $employee_name = 'Farid';
        $birth_date = '2005-11-11';
        $position = 'Software Engineer';
        $skills = ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL'];
        $join_date = '2025-09-26';
        $salary = 17000000;
        $career_goal = 'Menjadi Lead Developer';

        $birthDate = new DateTime($birth_date);
        $today = new DateTime();
        $age = $birthDate->diff($today)->y;

        $joinDate = new DateTime($join_date);
        $working_duration = $joinDate->diff($today)->days;

        if ($working_duration < 730) {
            $work_info = "Masih pegawai baru, tingkatkan pengalaman kerja!";
        } else {
            $work_info = "Sudah senior, jadilah teladan bagi rekan kerja!";
        }

        $data = [
            'employee_name'    => $employee_name,
            'age'              => $age,
            'position'         => $position,
            'skills'           => $skills,
            'join_date'        => $join_date,
            'working_duration' => $working_duration,
            'salary'           => $salary,
            'career_goal'      => $career_goal,
            'work_info'        => $work_info,
        ];

        // Panggil view pegawai.blade.php
        return view('pegawai', $data);
    }
}
