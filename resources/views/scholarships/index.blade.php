@extends('layouts.app')

@section('title', 'All Applications — Scholarship Application Tracker')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Scholarship Applications</h1>
            <p class="page-subtitle">Track, update, and manage student scholarship applications stored in MySQL.</p>
        </div>
        <a href="{{ route('scholarships.create') }}" class="btn btn-primary">+ Add Application</a>
    </div>

    <section class="stats-grid" aria-label="Application summary">
        <div class="stat-card">
            <div class="stat-label">Total Applications</div>
            <div class="stat-value">{{ $totalCount }}</div>
        </div>
        <div class="stat-card stat-approved">
            <div class="stat-label">Approved</div>
            <div class="stat-value">{{ $approvedCount }}</div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-label">Submitted / Under Review</div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
        <div class="stat-card stat-draft">
            <div class="stat-label">Drafts</div>
            <div class="stat-value">{{ $draftCount }}</div>
        </div>
    </section>

    <form method="GET" action="{{ route('scholarships.index') }}" class="filter-bar" aria-label="Filter applications">
        <div class="filter-group">
            <label for="search">Search</label>
            <input
                type="text"
                id="search"
                name="search"
                class="form-control"
                value="{{ $search }}"
                placeholder="Applicant, scholarship, or provider..."
            >
        </div>
        <div class="filter-group">
            <label for="status-filter">Status</label>
            <select id="status-filter" name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach ($statuses as $statusOption)
                    <option value="{{ $statusOption }}" @selected($selectedStatus === $statusOption)>
                        {{ $statusOption }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($search !== '' || $selectedStatus)
                <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card card-flush">
        @if ($applications->isEmpty())
            <div class="empty-state">
                <h3>No scholarship applications found</h3>
                @if ($search !== '' || $selectedStatus)
                    <p>No records match your current search or status filter.</p>
                    <a href="{{ route('scholarships.index') }}" class="btn btn-secondary">Clear Filters</a>
                @else
                    <p>Start tracking applications by adding your first scholarship record.</p>
                    <a href="{{ route('scholarships.create') }}" class="btn btn-primary">+ Add Application</a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant</th>
                            <th>Scholarship &amp; Provider</th>
                            <th>Amount (PHP)</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            @php
                                $badgeClass = 'badge-' . \Illuminate\Support\Str::slug($application->status);
                            @endphp
                            <tr>
                                <td>{{ $application->id }}</td>
                                <td class="cell-primary">{{ $application->applicant_name }}</td>
                                <td>
                                    <span class="cell-primary">{{ $application->scholarship_name }}</span>
                                    <span class="cell-sub">{{ $application->provider }}</span>
                                </td>
                                <td class="amount-cell">&#8369;{{ number_format((float) $application->amount, 2) }}</td>
                                <td>{{ $application->deadline->format('M d, Y') }}</td>
                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('scholarships.update-status', $application) }}"
                                        class="inline-form"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            class="status-select {{ $badgeClass }}"
                                            aria-label="Update status for {{ $application->applicant_name }}"
                                            onchange="this.form.submit()"
                                        >
                                            @foreach ($statuses as $statusOption)
                                                <option value="{{ $statusOption }}" @selected($application->status === $statusOption)>
                                                    {{ $statusOption }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="actions-cell">
                                    <div class="action-group">
                                        <a href="{{ route('scholarships.show', $application) }}" class="btn btn-info btn-sm">
                                            View
                                        </a>
                                        <a href="{{ route('scholarships.edit', $application) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('scholarships.destroy', $application) }}"
                                            class="inline-form"
                                            onsubmit="return confirm('Are you sure you want to delete this scholarship application? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
