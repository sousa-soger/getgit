<?php

namespace App\Http\Controllers\NewPackageControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GitHubService;

#use Illuminate\Http\Request;

class GetRepoController extends Controller
{
    public function repoindex(GitHubService $github)
    {
        $repos = config('github-repos');

        $repositories = [];

        foreach ($repos as $item){
            $repositories[] = [
                'id' => $item['id'],
                'owner' => $item['owner'],
                'repo' => $item['repo'],
                'label' => $item['label'],
            ];
        }

        return view('index', compact('repositories'));
    }

    public function index(GitHubService $github, Request $request)
    {
        $owner_repo = $request->input('owner_repo');

        [$owner, $repo] = explode('/', $owner_repo);

        $branches = $github->getBranches($owner, $repo);
        $tags     = $github->getTags($owner, $repo);
        $releases = $github->getReleases($owner, $repo);

        return view('test', compact('branches', 'tags', 'releases'));
    }
}
