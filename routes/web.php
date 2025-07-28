<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {
    return view('jobs', [
        'jobs' => [
            [
                'id' => 1,
                'title' => 'Web Developer',
                'salary' => '$60,000',
            ],
            [
                'id' => 2,
                'title' => 'Data Scientist',
                'salary' => '$90,000',
            ],
            [
                'id' => 3,
                'title' => 'UX Designer',
                'salary' => '$70,000',
            ]
        ]
    ]);
});

Route::get('/jobs/{id}', function ($id) {
    $jobs  = [
            [
                'id' => 1,
                'title' => 'Web Developer',
                'salary' => '$60,000',
            ],
            [
                'id' => 2,
                'title' => 'Data Scientist',
                'salary' => '$90,000',
            ],
            [
                'id' => 3,
                'title' => 'UX Designer',
                'salary' => '$70,000',
            ]
    ];

    $job = Arr::first($jobs, fn($job) => $job['id'] == $id);

    return view('job', ['job' => $job]);
});

Route::get('/contact', function () {
    return view('contact');
});