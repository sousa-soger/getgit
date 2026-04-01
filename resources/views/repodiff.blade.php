@extends('layouts.app-layout')

@section('title', 'Home')

@section('content')
    <div class="max-w-6xl mx-auto pt-4 space-y-8">
        <pre>{{ json_encode($diff, JSON_PRETTY_PRINT) }}</pre>
    </div>
@endsection