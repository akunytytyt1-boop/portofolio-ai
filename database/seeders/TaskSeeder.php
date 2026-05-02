<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    Task::create([
        'title' => 'Sistem Pakar Diagnosa Kerusakan',
        'description' => 'Implementasi metode Forward Chaining berbasis web.',
        'category' => 'Kecerdasan Buatan',
        'project_url' => 'https://infinityfree.net/tugas1',
    ]);
    
    Task::create([
        'title' => 'Algoritma A* untuk Pathfinding',
        'description' => 'Simulasi pencarian rute terpendek menggunakan Python dan visualisasi sederhana.',
        'category' => 'Kecerdasan Buatan',
        'project_url' => 'https://github.com/username/tugas-astar',
    ]);
}
}
