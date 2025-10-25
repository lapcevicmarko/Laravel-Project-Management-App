@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Project</h1>
    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @if(isset($project))
            @method('PUT')
        @endif
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $project->description ?? '') }}</textarea>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ (old('status', $project->status ?? '') == 'active') ? 'selected' : '' }}>Active</option>
                <option value="completed" {{ (old('status', $project->status ?? '') == 'completed') ? 'selected' : '' }}>Completed</option>
                <option value="deleted" {{ (old('status', $project->status ?? '') == 'deleted') ? 'selected' : '' }}>Deleted</option>
            </select>
        </div>
        <div class="form-group">
            <label for="manager_name">Manager Name</label>
            <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', $project->manager_name ?? '') }}" required>
        </div>
        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $project->start_date ?? '') }}" required>
        </div>
        <div class="form-group">
            <label for="end_date">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date ?? '') }}">
        </div>
        <button type="submit" class="btn btn-primary">Update Project</button>
        <a href="{{ route('projects.index') }}" class="btn btn-info">Back</a>
    </form>
</div>
@endsection