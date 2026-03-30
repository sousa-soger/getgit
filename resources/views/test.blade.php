@extends('layouts.app-layout')

@section('title', 'Home')

@section('content')
    <div class="max-w-6xl mx-auto pt-4 space-y-8">
        @if(empty($releases) && empty($tags) && empty($branches))
            <p class="text-red-500">Unable to fetch GitHub data. Please check your GitHub token configuration.</p>
        @else
            <select>
                <option value="">-- Choose a release --</option>
                @foreach($releases as $release)
                    <option value="{{ is_array($release) ? $release['id'] : $release }}">{{ is_array($release) ? ($release['name'] ?? $release['tag_name']) : $release }}</option>
                @endforeach
                @foreach($branches as $branch)
                    <option value="{{ is_array($branch) ? $branch['name'] : $branch }}">{{ is_array($branch) ? $branch['name'] : $branch }}</option>
                @endforeach
                @foreach($tags as $tag)
                    <option value="{{ is_array($tag) ? $tag['name'] : $tag }}">{{ is_array($tag) ? $tag['name'] : $tag }}</option>
                @endforeach
            </select>
        @endif
    </div>
@endsection