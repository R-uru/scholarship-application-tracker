@extends('layouts.app')

@section('title', 'Edit Application — Scholarship Application Tracker')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Scholarship Application</h1>
            <p class="page-subtitle">Updating record #{{ $scholarship->id }} for {{ $scholarship->applicant_name }}.</p>
        </div>
        <a href="{{ route('scholarships.show', $scholarship) }}" class="btn btn-secondary">&larr; Back to Details</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('scholarships.update', $scholarship) }}">
            @csrf
            @method('PUT')

            @include('scholarships._form', ['scholarship' => $scholarship])

            <div class="form-footer">
                <button type="submit" class="btn btn-primary">Update Application</button>
                <a href="{{ route('scholarships.show', $scholarship) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
