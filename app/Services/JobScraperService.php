<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\Skill;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class JobScraperService
{
    /**
     * Scrape jobs from supported sources.
     */
    public function scrape()
    {
        $skills = Skill::pluck('name')->toArray();
        
        if (empty($skills)) {
            return;
        }

        // Mocking some job data for now to demonstrate the filtering logic
        $mockJobs = [
            [
                'title' => 'Senior Laravel Developer',
                'company' => 'TechCorp',
                'description' => 'Looking for a Laravel expert who knows MySQL, Docker, and React.',
                'url' => 'https://example.com/job1',
                'salary' => '$120k - $150k',
                'location' => 'Remote',
            ],
            [
                'title' => 'Backend Engineer',
                'company' => 'StartupInc',
                'description' => 'Node.js and AWS experience required. Knowledge of Python is a plus.',
                'url' => 'https://example.com/job2',
                'salary' => '$100k',
                'location' => 'London',
            ],
            [
                'title' => 'Full Stack Developer',
                'company' => 'WebFlow',
                'description' => 'We need someone with PHP, Laravel, and Vue.js skills.',
                'url' => 'https://example.com/job3',
                'salary' => 'Competitive',
                'location' => 'Berlin',
            ],
        ];

        foreach ($mockJobs as $jobData) {
            $matchedSkills = [];
            foreach ($skills as $skill) {
                // Use word boundaries for more accurate matching (e.g. "PHP" won't match "GRAPH")
                $pattern = '/\b' . preg_quote($skill, '/') . '\b/i';
                if (preg_match($pattern, $jobData['description']) ||
                    preg_match($pattern, $jobData['title'])) {
                    $matchedSkills[] = $skill;
                }
            }

            if (!empty($matchedSkills)) {
                JobApplication::updateOrCreate(
                    ['url' => $jobData['url']],
                    [
                        'title' => $jobData['title'],
                        'company' => $jobData['company'],
                        'description' => $jobData['description'],
                        'salary' => $jobData['salary'],
                        'location' => $jobData['location'],
                        'skills_matched' => $matchedSkills,
                    ]
                );
            }
        }
    }
}
