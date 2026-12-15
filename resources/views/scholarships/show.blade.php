@extends('layouts.app')

@section('title', $scholarship->scholarship_name . ' — Scholarship Application Tracker')

@section('content')
    @php
        $badgeClass = 'badge-' . \Illuminate\Support\Str::slug($scholarship->status);
    @endphp

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $scholarship->scholarship_name }}</h1>
            <p class="page-subtitle">Application Record #{{ $scholarship->id }}</p>
        </div>
        <span class="badge {{ $badgeClass }}">{{ $scholarship->status }}</span>
    </div>

    <div class="card">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">Applicant Name</div>
                <div class="detail-value">{{ $scholarship->applicant_name }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Sponsoring Provider</div>
                <div class="detail-value">{{ $scholarship->provider }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Grant Amount</div>
                <div class="detail-value">&#8369;{{ number_format((float) $scholarship->amount, 2) }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Application Deadline</div>
                <div class="detail-value">{{ $scholarship->deadline->format('F d, Y') }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Current Status</div>
                <div class="detail-value">
                    <form
                        method="POST"
                        action="{{ route('scholarships.update-status', $scholarship) }}"
                        class="inline-form"
                    >
                        @csrf
                        @method('PATCH')
                        <select
                            name="status"
                            class="status-select {{ $badgeClass }}"
                            aria-label="Update status for {{ $scholarship->applicant_name }}"
                            onchange="this.form.submit()"
                        >
                            @foreach ($statuses as $statusOption)
                                <option value="{{ $statusOption }}" @selected($scholarship->status === $statusOption)>
                                    {{ $statusOption }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Record Timestamps</div>
                <div class="detail-value">
                    Created: {{ $scholarship->created_at->format('M d, Y g:i A') }}<br>
                    Updated: {{ $scholarship->updated_at->format('M d, Y g:i A') }}
                </div>
            </div>

            <div class="detail-item full-width">
                <div class="detail-label">Notes &amp; Requirements</div>
                <div class="detail-value">{{ $scholarship->notes ?: 'No additional notes provided.' }}</div>
            </div>
        </div>

        <div class="detail-actions">
            <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">&larr; Back to List</a>

            <div class="action-group">
                <a href="{{ route('scholarships.edit', $scholarship) }}" class="btn btn-warning">Edit Application</a>

                <form
                    method="POST"
                    action="{{ route('scholarships.destroy', $scholarship) }}"
                    class="inline-form"
                    onsubmit="return confirm('Are you sure you want to delete this scholarship application? This action cannot be undone.');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Application</button>
                </form>
            </div>
        </div>
    </div>
@endsection
