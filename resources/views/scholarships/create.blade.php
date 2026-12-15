@extends('layouts.app')

@section('title', 'Add Application — Scholarship Application Tracker')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Add Scholarship Application</h1>
            <p class="page-subtitle">Fill out the details below to save a new scholarship application.</p>
        </div>
        <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">&larr; Back to List</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('scholarships.store') }}">
            @csrf

            @include('scholarships._form')

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Save Application</button>
                <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
