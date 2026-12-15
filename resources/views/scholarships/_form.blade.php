@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Please fix the following errors before saving:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">
    <div class="form-group">
        <label for="applicant_name" class="form-label">
            Applicant Name <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="applicant_name"
            name="applicant_name"
            maxlength="120"
            class="form-control @error('applicant_name') is-invalid @enderror"
            value="{{ old('applicant_name', $scholarship->applicant_name ?? '') }}"
            placeholder="e.g., Maria Clara Santos"
            required
        >
        @error('applicant_name')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="scholarship_name" class="form-label">
            Scholarship Name <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="scholarship_name"
            name="scholarship_name"
            maxlength="150"
            class="form-control @error('scholarship_name') is-invalid @enderror"
            value="{{ old('scholarship_name', $scholarship->scholarship_name ?? '') }}"
            placeholder="e.g., CHED Tulong Dunong Program"
            required
        >
        @error('scholarship_name')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="provider" class="form-label">
            Provider / Sponsoring Agency <span class="required-mark">*</span>
        </label>
        <input
            type="text"
            id="provider"
            name="provider"
            maxlength="150"
            class="form-control @error('provider') is-invalid @enderror"
            value="{{ old('provider', $scholarship->provider ?? '') }}"
            placeholder="e.g., Commission on Higher Education (CHED)"
            required
        >
        @error('provider')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="amount" class="form-label">
            Grant Amount (PHP) <span class="required-mark">*</span>
        </label>
        <input
            type="number"
            id="amount"
            name="amount"
            step="0.01"
            min="0"
            max="99999999.99"
            class="form-control @error('amount') is-invalid @enderror"
            value="{{ old('amount', isset($scholarship) ? $scholarship->amount : '') }}"
            placeholder="e.g., 15000.00"
            required
        >
        @error('amount')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="deadline" class="form-label">
            Application Deadline <span class="required-mark">*</span>
        </label>
        <input
            type="date"
            id="deadline"
            name="deadline"
            class="form-control @error('deadline') is-invalid @enderror"
            value="{{ old('deadline', isset($scholarship) && $scholarship->deadline ? $scholarship->deadline->format('Y-m-d') : '') }}"
            required
        >
        @error('deadline')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="status" class="form-label">
            Application Status <span class="required-mark">*</span>
        </label>
        <select
            id="status"
            name="status"
            class="form-control @error('status') is-invalid @enderror"
            required
        >
            @foreach ($statuses as $statusOption)
                <option
                    value="{{ $statusOption }}"
                    @selected(old('status', $scholarship->status ?? 'Draft') === $statusOption)
                >
                    {{ $statusOption }}
                </option>
            @endforeach
        </select>
        @error('status')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group full-width">
        <label for="notes" class="form-label">
            Notes / Requirements Checklist
        </label>
        <textarea
            id="notes"
            name="notes"
            maxlength="1000"
            class="form-control @error('notes') is-invalid @enderror"
            placeholder="Optional remarks, required documents, or interview details..."
        >{{ old('notes', $scholarship->notes ?? '') }}</textarea>
        @error('notes')
            <span class="error-text">{{ $message }}</span>
        @enderror
    </div>
</div>
