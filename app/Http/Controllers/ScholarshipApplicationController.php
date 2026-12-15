<?php

namespace App\Http\Controllers;

use App\Models\ScholarshipApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScholarshipApplicationController extends Controller
{
    /**
     * Display a listing of scholarship applications.
     */
    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status');
        $search = trim((string) $request->query('search', ''));

        $applications = ScholarshipApplication::query()
            ->when(
                $selectedStatus && in_array($selectedStatus, ScholarshipApplication::STATUSES, true),
                fn ($query) => $query->where('status', $selectedStatus)
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('applicant_name', 'like', "%{$search}%")
                        ->orWhere('scholarship_name', 'like', "%{$search}%")
                        ->orWhere('provider', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $totalCount = ScholarshipApplication::count();
        $approvedCount = ScholarshipApplication::where('status', 'Approved')->count();
        $pendingCount = ScholarshipApplication::whereIn('status', ['Submitted', 'Under Review'])->count();
        $draftCount = ScholarshipApplication::where('status', 'Draft')->count();

        return view('scholarships.index', [
            'applications' => $applications,
            'statuses' => ScholarshipApplication::STATUSES,
            'selectedStatus' => $selectedStatus,
            'search' => $search,
            'totalCount' => $totalCount,
            'approvedCount' => $approvedCount,
            'pendingCount' => $pendingCount,
            'draftCount' => $draftCount,
        ]);
    }

    /**
     * Show the form for creating a new scholarship application.
     */
    public function create(): View
    {
        return view('scholarships.create', [
            'statuses' => ScholarshipApplication::STATUSES,
        ]);
    }

    /**
     * Store a newly created scholarship application in MySQL.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'scholarship_name' => ['required', 'string', 'max:150'],
            'provider' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::in(ScholarshipApplication::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        ScholarshipApplication::create($validated);

        return redirect()
            ->route('scholarships.index')
            ->with('success', 'Scholarship application added successfully.');
    }

    /**
     * Display the specified scholarship application.
     */
    public function show(ScholarshipApplication $scholarship): View
    {
        return view('scholarships.show', [
            'scholarship' => $scholarship,
            'statuses' => ScholarshipApplication::STATUSES,
        ]);
    }

    /**
     * Show the form for editing the specified scholarship application.
     */
    public function edit(ScholarshipApplication $scholarship): View
    {
        return view('scholarships.edit', [
            'scholarship' => $scholarship,
            'statuses' => ScholarshipApplication::STATUSES,
        ]);
    }

    /**
     * Update the specified scholarship application in MySQL.
     */
    public function update(Request $request, ScholarshipApplication $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'scholarship_name' => ['required', 'string', 'max:150'],
            'provider' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::in(ScholarshipApplication::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $scholarship->update($validated);

        return redirect()
            ->route('scholarships.show', $scholarship)
            ->with('success', 'Scholarship application updated successfully.');
    }

    /**
     * Quickly update only the status of a scholarship application.
     */
    public function updateStatus(Request $request, ScholarshipApplication $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ScholarshipApplication::STATUSES)],
        ]);

        $scholarship->update($validated);

        return back()
            ->with('success', "Status for {$scholarship->applicant_name} updated to {$validated['status']}.");
    }

    /**
     * Remove the specified scholarship application from MySQL.
     */
    public function destroy(ScholarshipApplication $scholarship): RedirectResponse
    {
        $scholarship->delete();

        return redirect()
            ->route('scholarships.index')
            ->with('success', 'Scholarship application deleted successfully.');
    }
}
