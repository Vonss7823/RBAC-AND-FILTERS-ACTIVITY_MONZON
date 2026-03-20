<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'   => 'Johann Von Monzon',
                'email'  => '423004002@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
            [
                'name'   => 'king Charles',
                'email'  => '42378238@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
            [
                'name'   => 'Ralp benedict ',
                'email'  => '42305789@ntc.edu.ph',
                'course' => 'Information Technology',
            ],
        ];

        // Using Query Builder to insert data
    }
}