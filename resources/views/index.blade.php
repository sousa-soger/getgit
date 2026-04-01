@extends('layouts.app-layout')

@section('title', 'Home')

@section('content')
    <div class="max-w-6xl mx-auto pt-4 space-y-8" x-data="{
                selectedRepository: '',
            }">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">testing</h1>
            <p class="text-sm text-slate-500 mt-1">bruh</p>
        </div>

        <x-ui.card class="p-6">
            <h2 class="text-lg font-semibold text-slate-900">Choose repo</h2>

            <!-- Repository Selection -->
            <div>
                <form action="{{ route('repo.submit') }}" method="POST">
                    @csrf
                    <label for="repository">Select a repository:</label>
                    <select id="repository" x-model="selectedRepository" name="repository"
                        class="border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choose a repository --</option>
                        @foreach($repositories as $repository)
                            <option value="{{ $repository['id'] }}">
                                {{ $repository['label'] }} ({{ $repository['owner'] }}/{{ $repository['repo'] }})
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" :value="selectedRepository" name="owner_repo">
                    <x-ui.primary-button type="submit" class="ml-4">Submit</x-ui.primary-button>
                </form>
            </div>

            <div class="mt-6">
                <a href="{{ route('home') }}">
                    <x-ui.primary-button>Test button</x-ui.primary-button>
                </a>
                <a href="{{ route('diff') }}">
                    <x-ui.primary-button>Diff button</x-ui.primary-button>
                </a>
            </div>
        </x-ui.card>
        <footer class="pt-6 text-sm text-slate-500">
            <p class="text-xl">Testing Information:</p>
            <div>
                <p>Selected Repository: <span x-text="selectedRepository" class="text-black"></span></p>
            </div>
        </footer>
    </div>
@endsection