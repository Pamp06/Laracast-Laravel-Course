<?php

namespace App\Models;

use Illuminate\Support\Arr;

class Job
{
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Project Manager',
                'salary' => '$80.000',
            ],
            [
                'id' => 2,
                'title' => 'Data Analyst',
                'salary' => '$65.000',
            ],
            [
                'id' => 3,
                'title' => 'Software Engineer',
                'salary' => '$50.000',
            ],
        ];
    }

    public static function find(int $id): array
    {
        $job = Arr::first(static::all(), fn ($job) => $job['id'] == $id);

        if (! $job) {
            abort(404);
        }

        return $job;
    }
}
