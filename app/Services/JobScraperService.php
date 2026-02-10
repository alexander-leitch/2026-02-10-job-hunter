<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Recruiter;
use App\Models\Skill;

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

        // Mocking some job data with agent and work type info
        $mockJobs = [
            [
                'title' => 'Senior Laravel Developer',
                'company' => 'TechCorp',
                'agent_name' => 'Sarah Smith',
                'agent_company' => 'Premium Talent',
                'work_type' => 'Remote',
                'description' => 'Looking for a Laravel expert who knows MySQL, Docker, and React.',
                'url' => 'https://example.com/job1',
                'salary' => '$120k - $150k',
                'location' => 'Remote',
            ],
            [
                'title' => 'Backend Engineer',
                'company' => 'StartupInc',
                'agent_name' => null,
                'agent_company' => null,
                'work_type' => 'Office',
                'description' => 'Node.js and AWS experience required. Knowledge of Python is a plus.',
                'url' => 'https://example.com/job2',
                'salary' => '$100k',
                'location' => 'London',
            ],
            [
                'title' => 'Full Stack Developer',
                'company' => 'WebFlow',
                'agent_name' => 'Mike Jones',
                'agent_company' => 'Hays Recruitment',
                'work_type' => 'Hybrid',
                'description' => 'We need someone with PHP, Laravel, and Vue.js skills.',
                'url' => 'https://example.com/job3',
                'salary' => 'Competitive',
                'location' => 'Berlin',
            ],
        ];

        foreach ($mockJobs as $jobData) {
            $matchedSkills = [];
            foreach ($skills as $skill) {
                $pattern = '/\b'.preg_quote($skill, '/').'\b/i';
                if (preg_match($pattern, $jobData['description']) ||
                    preg_match($pattern, $jobData['title'])) {
                    $matchedSkills[] = $skill;
                }
            }

            if (! empty($matchedSkills)) {
                // Handle Company
                $company = Company::firstOrCreate(['name' => $jobData['company']]);

                // Handle Recruiter
                $recruiterId = null;
                if (! empty($jobData['agent_name'])) {
                    $recruiter = Recruiter::firstOrCreate(
                        ['name' => $jobData['agent_name']],
                        ['agency_name' => $jobData['agent_company']]
                    );
                    $recruiterId = $recruiter->id;
                }

                JobApplication::updateOrCreate(
                    ['url' => $jobData['url']],
                    [
                        'title' => $jobData['title'],
                        'company' => $jobData['company'], // Keep legacy field for now
                        'company_id' => $company->id,
                        'recruiter_id' => $recruiterId,
                        'work_type' => $jobData['work_type'] ?? 'Remote',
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
