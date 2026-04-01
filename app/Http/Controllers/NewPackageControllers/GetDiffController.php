<?php

namespace App\Http\Controllers\NewPackageControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GitHubService;

class GetDiffController extends Controller
{
    public function BaseHeadDiff(GitHubService $github)
    {   
        $owner = 'Revolutionary-Games';
        $repo = 'Thrive';
        $base = 'v1.0.1.1';
        $head = 'v1.0.1';

        $diff = $github->getDiff($owner, $repo, $base, $head);

        return view('repodiff', compact('diff'));
    }
}
