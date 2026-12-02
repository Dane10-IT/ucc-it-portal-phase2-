<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [

            [
                'name' => 'David Thompson',
                'position' => 'Head of Department',
                'department' => 'Information Technology',
                'email' => 'david@php.edu.stu.jam',
                'phone' => '255-253-5496',
                'photo' => 'davids.jpg'
            ],

            [
                'name' => 'Dian George',
                'position' => 'Lecturer',
                'department' => 'Information Technology',
                'email' => 'dian8@php.edu.stu.jam',
                'phone' => '255-654-3696',
                'photo' => 'diane.jpg'
            ],

            [
                'name' => 'May Clarke',
                'position' => 'Programme Coordinator',
                'department' => 'Information Technology',
                'email' => 'may58@php.edu.stu.jam',
                'phone' => '255-685-1001',
                'photo' => 'mey.jpg'
            ],

            [
                'name' => 'Denise Patterson',
                'position' => 'Lecturer',
                'department' => 'Information Technology',
                'email' => 'denisep@php.edu.stu.jam',
                'phone' => '255-005-1581',
                'photo' => 'den.jpg'
            ],

            [
                'name' => 'Lloyd Mcpherson',
                'position' => 'Lecturer',
                'department' => 'Information Technology',
                'email' => 'lloydmpherson@php.edu.stu.jam',
                'phone' => '255-541-1669',
                'photo' => 'loyd.jpg'
            ]

        ];

        foreach ($staff as $member) {

            Staff::firstOrCreate(
                ['email' => $member['email']],
                $member
            );

        }
    }
}