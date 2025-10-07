<?php

namespace Database\Seeders;

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Faculty;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FacultySeeder extends Seeder
{
    public function run()
    {
        $faculties = [
            [
                'slug' => 'dr-esckinder-taddesse',
                'name' => 'Dr. Esckinder Taddesse',
                'title' => 'Principal',
                'credentials' => 'PhD, ThD',
                'image' => '/images/programs/The Director.jpeg',
                'email' => 'touch.esck@yahoo.com',
                'phone' => '+251 927 95 68 70',
                'bio' => 'Dr. Esckinder Taddesse serves as the Principal of AIIS and brings extensive experience in theological education and leadership. With a PhD and ThD, he has dedicated his career to advancing contextual theological education in Africa. His research interests include African Christian theology, leadership development, and missiology.',
                'education' => [
                    [
                        'degree' => 'PhD in Philosophy',
                        'institution' => 'South African Theological Seminary Johannesburg, South Africa',
                        'year' => '2015'
                    ],
                    [
                        'degree' => 'ThD (Doctor of Theology)',
                        'institution' => 'Asia Baptist Graduate Theological Seminary (ABGTS), Philippines',
                        'year' => '2012'
                    ],
                    [
                        'degree' => 'MTh (Master of Theology)',
                        'institution' => 'Ethiopian Graduate School of Theology',
                        'year' => '2008'
                    ],
                    [
                        'degree' => 'BTh (Bachelor of Theology)',
                        'institution' => 'Evangelical Theological College, Addis Ababa',
                        'year' => '2004'
                    ]
                ],
                'courses' => [
                    'Advanced Systematic Theology',
                    'Advanced Practical and Theological Studies',
                    'Philosophy of Theology',
                    'Biblical Hermeneutics',
                    'Theological Research Methods'
                ],
                'publications' => [
                    [
                        'title' => '',
                        'year' => '',
                        'publisher' => ''
                    ]
                ],
                'research' => [
                    'Systematic Theology',
                    'Christology',
                    'Philosophy of Theology',
                    'Biblical Hermeneutics',
                    'The Ethiopian Orthodox Church context'
                ],
                'office_hours' => [
                    'regular' => [
                        ['day' => 'Monday', 'hours' => '10:00 AM - 2:00 PM'],
                        ['day' => 'Wednesday', 'hours' => '1:00 PM - 5:00 PM'],
                        ['day' => 'Friday', 'hours' => '9:00 AM - 12:00 PM'],
                    ],
                    'appointmentInfo' => 'Students can schedule appointments outside of regular office hours by email or phone.'
                ]
            ],
        ];

        foreach ($faculties as $faculty) {
            Faculty::create($faculty);
        }
    }
}
