<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [

            [
                'code' => 'ITT101',
                'name' => 'Introduction to Computing',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Introduction to computer systems.'
            ],

            [
                'code' => 'TIT202',
                'name' => 'Intro to Technology',
                'credits' => 4,
                'prerequisites' => null,
                'description' => 'Introduction to Modern Technology.'
            ],

            [
                'code' => 'SIC241',
                'name' => 'Intro to Science',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Basic concepts of Human Biology.'
            ],

            [
                'code' => 'IFS102',
                'name' => 'Programming Fundamentals',
                'credits' => 4,
                'prerequisites' => 'ITT101',
                'description' => 'Basic programming concepts.'
            ],

            [
                'code' => 'ITT203',
                'name' => 'Artificial Intelligence',
                'credits' => 4,
                'prerequisites' => 'IFS102',
                'description' => 'Understanding AI concepts and applications.'
            ],

            [
                'code' => 'ITD202',
                'name' => 'Web Development',
                'credits' => 3,
                'prerequisites' => 'IFS102',
                'description' => 'Web development technologies and frameworks.'
            ],

            [
                'code' => 'PAA206',
                'name' => 'Principles of Accounts',
                'credits' => 4,
                'prerequisites' => null,
                'description' => 'Basic concepts of accounting.'
            ],

            [
                'code' => 'ENS506',
                'name' => 'Engineering Security',
                'credits' => 3,
                'prerequisites' => 'ITT203',
                'description' => 'Understanding security concepts and practices.'
            ],

            [
                'code' => 'ITI591',
                'name' => 'Data Communication',
                'credits' => 3,
                'prerequisites' => 'ITT101',
                'description' => 'Data communication and network systems.'
            ],

            [
                'code' => 'APC208',
                'name' => 'Accounts Practice',
                'credits' => 3,
                'prerequisites' => 'PAA206',
                'description' => 'Creating accounts and ledgers.'
            ]

        ];

        foreach ($courses as $course) {

    Course::firstOrCreate(
        ['code' => $course['code']],
        $course
    );

}

    }
}
