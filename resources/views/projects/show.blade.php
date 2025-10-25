@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $project->name }}</h1>
    <p>Description:<br> {{ $project->description }}</p>
    <p>Status: {{ $project->status }}</p>
    <p>Manager: {{ $project->manager_name }}</p>
    <p>Start Date: {{ $project->start_date }}</p>
    <p>End Date: {{ $project->end_date }}</p>
    <a href="{{ route('projects.index') }}" class="btn btn-info">Back</a>
</div>
@endsection