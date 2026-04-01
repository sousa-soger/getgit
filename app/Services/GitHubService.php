<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GitHubService
{
    protected string $baseUrl = 'https://api.github.com';

    protected function client()
    {
        $client = Http::withHeaders([
            'Accept' => 'application/vnd.github+json',
            'X-GitHub-Api-Version' => '2022-11-28',
        ]);

        if (!empty(env('GITHUB_TOKEN'))) {
            $client = $client->withToken(env('GITHUB_TOKEN'));
        }

        return $client;
    }

    public function getDiff(string $owner, string $repo, string $base, string $head): array
    {
        $response = $this->client()->get("{$this->baseUrl}/repos/{$owner}/{$repo}/compare/tags/{$base}...tags/{$head}");
        return $response->successful() ? $response->json() : [];
    }
    public function getBranches(string $owner, string $repo): array
    {
        $response = $this->client()->get("{$this->baseUrl}/repos/{$owner}/{$repo}/branches");
        return $response->successful() ? $response->json() : [];
    }

    public function getTags(string $owner, string $repo): array
    {
        $response = $this->client()->get("{$this->baseUrl}/repos/{$owner}/{$repo}/tags");
        return $response->successful() ? $response->json() : [];
    }

    public function getReleases(string $owner, string $repo): array
    {
        $response = $this->client()->get("{$this->baseUrl}/repos/{$owner}/{$repo}/releases");
        return $response->successful() ? $response->json() : [];
    }
}