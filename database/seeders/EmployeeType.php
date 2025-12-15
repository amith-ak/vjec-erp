<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeType extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EmployeeType::create(
            [
            'title' => 'teching',
            'status' => 1,          
            ],
            [
            'title' => 'non-teching',
            'status' => 1,          
            ],
    );
    }
}
