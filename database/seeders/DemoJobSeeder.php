<?php

namespace Database\Seeders;

use App\Enums\JobSiteEnum;
use App\Enums\UserEnum;
use App\Models\Job;
use Illuminate\Database\Seeder;

/**
 * Sample vacancies for the demo account, so the jobs list has something to show.
 */
class DemoJobSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            ['Senior PHP Developer', 'Brightwave Digital', 'London', 65000, 80000, JobSiteEnum::REED, true, 0],
            ['Laravel Developer', 'Northfield Labs', 'Manchester', 55000, 70000, JobSiteEnum::LARAJOBS, true, 0],
            ['Full-Stack Engineer (Laravel & Vue)', 'Harbour Software', 'Remote (UK)', 60000, 75000, JobSiteEnum::LARAJOBS, false, 1],
            ['Backend Engineer, PHP', 'Kestrel Payments', 'Bristol', 62000, 78000, JobSiteEnum::REED, false, 1],
            ['Lead Software Engineer', 'Ashgrove Health', 'Leeds', 75000, 90000, JobSiteEnum::JOBLEADS, true, 2],
            ['Laravel & Livewire Developer', 'Tidewater Studio', 'Remote (UK)', 50000, 65000, JobSiteEnum::LARAJOBS, false, 2],
            ['PHP Developer', 'Copperline Retail', 'Birmingham', 45000, 58000, JobSiteEnum::REED, false, 3],
            ['Staff Engineer, Platform', 'Fernhill Cloud', 'London', 85000, 105000, JobSiteEnum::JOBLEADS, false, 3],
            ['Full-Stack Developer (Vue.js)', 'Oakmere Travel', 'Edinburgh', 52000, 66000, JobSiteEnum::REED, false, 4],
            ['Senior Laravel Engineer', 'Stonebridge Analytics', 'Remote (UK)', 68000, 82000, JobSiteEnum::LARAJOBS, false, 5],
        ];

        foreach ($jobs as $index => [$title, $employer, $location, $min, $max, $site, $favourited, $daysAgo]) {
            Job::factory()->create([
                'user_id' => UserEnum::DEMO->value,
                'job_site_id' => $site->value,
                'job_id' => 9000 + $index,
                'title' => $title,
                'description' => '<p>Join a friendly product team building and maintaining a modern PHP application.</p>',
                'employer' => $employer,
                'location' => $location,
                'min_salary' => $min,
                'max_salary' => $max,
                'url' => 'https://example.com/jobs/'.(9000 + $index),
                'favourited' => $favourited,
                'posted_at' => now()->subDays($daysAgo),
            ]);
        }
    }
}
