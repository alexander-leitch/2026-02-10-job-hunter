<?php

namespace App\Services;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobSource;
use App\Models\Recruiter;
use App\Models\Skill;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\DomCrawler\Crawler;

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

        $sources = JobSource::where('is_active', true)->get();
        if ($sources->isEmpty()) {
            return;
        }

        foreach ($sources as $source) {
            $this->scrapeSource($source, $skills);
        }
    }

    protected function scrapeSource(JobSource $source, array $skills)
    {
        $selectors = $source->selectors;
        if (empty($selectors) || ! isset($selectors['container'])) {
            return;
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            ])->get($source->url);

            if (! $response->successful()) {
                \Log::error("Failed to fetch source: {$source->name} at {$source->url}");

                return;
            }

            $crawler = new Crawler($response->body());

            $crawler->filter($selectors['container'])->each(function (Crawler $node) use ($source, $selectors, $skills) {
                try {
                    $jobData = $this->extractJobData($node, $selectors, $source);
                    if ($jobData) {
                        $this->processJob($jobData, $skills);
                    }
                } catch (\Exception $e) {
                    \Log::warning("Error extracting job from {$source->name}: ".$e->getMessage());
                }
            });

        } catch (\Exception $e) {
            \Log::error("Scraping error for {$source->name}: ".$e->getMessage());
        }
    }

    protected function extractJobData(Crawler $node, array $selectors, JobSource $source)
    {
        $title = $this->nodeText($node, $selectors['title'] ?? null);
        $company = $this->nodeText($node, $selectors['company'] ?? null);
        $description = $this->nodeText($node, $selectors['description'] ?? null);
        $location = $this->nodeText($node, $selectors['location'] ?? null);
        $salary = $this->nodeText($node, $selectors['salary'] ?? null);

        // Link handling
        $linkNode = $node->filter($selectors['link'] ?? 'a')->first();
        $url = $linkNode->count() ? $linkNode->attr('href') : null;

        if ($url && ! Str::startsWith($url, 'http')) {
            $baseUrl = parse_url($source->url, PHP_URL_SCHEME).'://'.parse_url($source->url, PHP_URL_HOST);
            $url = rtrim($baseUrl, '/').'/'.ltrim($url, '/');
        }

        if (! $title || ! $url) {
            return null;
        }

        return [
            'title' => $title,
            'company' => $company ?: 'Unknown',
            'description' => $description ?: '',
            'url' => $url,
            'location' => $location ?: 'N/A',
            'salary' => $salary ?: 'N/A',
            'agent_name' => $this->nodeText($node, $selectors['agent_name'] ?? null),
            'agent_company' => $this->nodeText($node, $selectors['agent_company'] ?? null),
            'work_type' => $this->determineWorkType($description, $node, $selectors),
        ];
    }

    protected function nodeText(Crawler $node, $selector)
    {
        if (! $selector) {
            return null;
        }
        $filtered = $node->filter($selector);

        return $filtered->count() ? trim($filtered->first()->text()) : null;
    }

    protected function determineWorkType($description, Crawler $node, array $selectors)
    {
        $type = $this->nodeText($node, $selectors['work_type'] ?? null);
        if ($type) {
            return $type;
        }

        $text = strtolower($description.' '.$this->nodeText($node, $selectors['title'] ?? ''));
        if (Str::contains($text, ['remote', 'work from home', 'wfh'])) {
            return 'Remote';
        }
        if (Str::contains($text, ['hybrid', 'flexible'])) {
            return 'Hybrid';
        }

        return 'Office';
    }

    protected function processJob(array $jobData, array $skills)
    {
        $matchedSkills = [];
        foreach ($skills as $skill) {
            $pattern = '/\b'.preg_quote($skill, '/').'\b/i';
            if (preg_match($pattern, $jobData['description'].' '.$jobData['title'])) {
                $matchedSkills[] = $skill;
            }
        }

        if (! empty($matchedSkills)) {
            $company = Company::firstOrCreate(['name' => $jobData['company']]);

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
                    'company' => $jobData['company'],
                    'company_id' => $company->id,
                    'recruiter_id' => $recruiterId,
                    'work_type' => $jobData['work_type'],
                    'description' => $jobData['description'],
                    'salary' => $jobData['salary'],
                    'location' => $jobData['location'],
                    'skills_matched' => $matchedSkills,
                ]
            );
        }
    }
}
