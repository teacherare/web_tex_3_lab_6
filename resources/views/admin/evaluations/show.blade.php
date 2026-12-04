@extends('admin.layouts.app')
@section('title', 'Evaluation details')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h3 mb-1">Evaluation details</h2>
        <p class="text-body-secondary mb-0">Visitor feedback and ratings.</p>
    </div>
    <a href="{{ url('/admin/evaluations') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header"><strong>Evaluation status</strong></div>
    <div class="card-body">
        <form action="{{ url('/admin/evaluations/'.($evaluation->id ?? '')) }}" method="POST" class="row g-2 align-items-end">
            @csrf
            @method('PATCH')
            <div class="col-md-6">
                <label class="form-label">Status</label>
                @php $evaluationStatus = $evaluation->status ?? 'new'; @endphp
                <select name="status" class="form-select">
                    <option value="new" @selected($evaluationStatus === 'new')>New</option>
                    <option value="read" @selected($evaluationStatus === 'read')>Read</option>
                    <option value="needs_reply" @selected($evaluationStatus === 'needs_reply')>Needs reply</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Update status</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Name</dt><dd class="col-sm-9">{{ $evaluation->name ?? '' }}</dd>
            <dt class="col-sm-3">Contact</dt><dd class="col-sm-9">{{ $evaluation->contact_information ?? '' }}</dd>
            <dt class="col-sm-3">User level</dt><dd class="col-sm-9">{{ $evaluation->user_level ?? '' }}</dd>
            <dt class="col-sm-3">Sections</dt><dd class="col-sm-9">{{ is_array($evaluation->evaluation_sections ?? null) ? implode(', ', $evaluation->evaluation_sections) : ($evaluation->evaluation_sections ?? '') }}</dd>
            <dt class="col-sm-3">Feedback</dt><dd class="col-sm-9">{!! nl2br(e($evaluation->feedback ?? '')) !!}</dd>
            <dt class="col-sm-3">Content rating</dt><dd class="col-sm-9">{{ $evaluation->content_rating ?? '' }}</dd>
            <dt class="col-sm-3">Design rating</dt><dd class="col-sm-9">{{ $evaluation->design_rating ?? '' }}</dd>
            <dt class="col-sm-3">Functionality rating</dt><dd class="col-sm-9">{{ $evaluation->functionality_rating ?? '' }}</dd>
            <dt class="col-sm-3">Photo path</dt><dd class="col-sm-9">{{ $evaluation->photo ?? '' }}</dd>
        </dl>
    </div>
</div>
@endsection
