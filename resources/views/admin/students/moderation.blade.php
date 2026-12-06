@extends('admin.layouts.app')
@section('title', 'Student moderation')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="h3 mb-1">Student moderation</h2>
        <p class="text-body-secondary mb-0">Review submitted information before publication.</p>
    </div>
    <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">Back to Students</a>
</div>
@if (session('moderation_status'))
    <div class="alert alert-success">{{ session('moderation_status') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul></div>
@endif
<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach (['pending', 'approved', 'rejected', 'all'] as $filter)
        <a href="{{ route('admin.students.moderation.index', ['status' => $filter]) }}"
           class="btn btn-sm {{ $status === $filter ? 'btn-primary' : 'btn-outline-primary' }}">{{ ucfirst($filter) }}</a>
    @endforeach
</div>
@forelse ($students as $student)
    <article class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h3 class="h5 mb-0">{{ $student->name }}</h3>
                <span class="badge {{ $student->status === 'approved' ? 'bg-success' : ($student->status === 'rejected' ? 'bg-danger' : 'bg-secondary') }}">{{ ucfirst($student->status) }}</span>
            </div>
            <p class="text-body-secondary small mt-2">Record #{{ $student->id }} · User #{{ $student->user_id }} · {{ ucfirst($student->category) }}</p>
            <div class="row g-3 mb-3">
                @foreach (['card_photo' => 'Card photo', 'profile_photo' => 'Profile photo'] as $field => $label)
                    @if ($student->$field)
                        <div class="col-sm-6">
                            <p class="small mb-1">{{ $label }}</p>
                            <a href="{{ route('student.photo', [$student, $field]) }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ route('student.photo', [$student, $field]) }}" alt="{{ $label }}" class="img-fluid rounded border" style="max-height: 180px; object-fit: contain" loading="lazy">
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <h4 class="h6">Card text</h4>
            <p style="white-space: pre-wrap; overflow-wrap: anywhere">{{ $student->short_description ?: '—' }}</p>
            <h4 class="h6">Profile text</h4>
            <p style="white-space: pre-wrap; overflow-wrap: anywhere">{{ $student->profile_description ?: '—' }}</p>
            @if ($student->status === 'rejected' && $student->rejection_reason)
                <p class="text-danger">Previous reason: {{ $student->rejection_reason }}</p>
            @endif
            <form method="POST" action="{{ route('admin.students.moderation.update', $student) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="revision" value="{{ $revisions[$student->id] }}">
                <label class="form-label" for="reason-{{ $student->id }}">Reason for rejection (required when rejecting)</label>
                <textarea class="form-control mb-2" id="reason-{{ $student->id }}" name="rejection_reason" maxlength="1000" rows="2">{{ $student->rejection_reason }}</textarea>
                <button type="submit" name="status" value="approved" class="btn btn-success">Approve</button>
                <button type="submit" name="status" value="rejected" class="btn btn-outline-danger">Reject</button>
            </form>
        </div>
    </article>
@empty
    <div class="alert alert-info">No submissions found for this status.</div>
@endforelse
{{ $students->links('pagination::bootstrap-5') }}
@endsection
