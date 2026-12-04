@extends('admin.layouts.app')
@section('title', 'Website Evaluations')
@section('content')
@php
    $allEvaluations = collect($evaluations ?? []);
    $activeStatus = request('status', 'all');
    $filteredEvaluations = $activeStatus === 'all'
        ? $allEvaluations
        : $allEvaluations->filter(fn ($item) => ($item->status ?? 'new') === $activeStatus);

    $statusLabels = [
        'new' => 'New',
        'read' => 'Read',
        'needs_reply' => 'Needs reply',
    ];
@endphp

<div class="mb-3">
    <h2 class="h3 mb-1">Website Evaluations</h2>
    <p class="text-body-secondary mb-0">Review, group and manage visitor feedback and website ratings.</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ url('/admin/evaluations') }}" class="btn {{ $activeStatus === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">All <span class="badge text-bg-light">{{ $allEvaluations->count() }}</span></a>
            @foreach($statusLabels as $statusKey => $statusLabel)
                <a href="{{ url('/admin/evaluations') }}?status={{ $statusKey }}" class="btn {{ $activeStatus === $statusKey ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $statusLabel }}
                    <span class="badge text-bg-light">{{ $allEvaluations->filter(fn ($item) => ($item->status ?? 'new') === $statusKey)->count() }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Status</th><th>Name</th><th>User level</th><th>Content</th><th>Design</th><th>Functionality</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($filteredEvaluations as $evaluation)
                    @php $evaluationStatus = $evaluation->status ?? 'new'; @endphp
                    <tr>
                        <td>{{ $evaluation->id }}</td>
                        <td>
                            @if($evaluationStatus === 'new')
                                <span class="badge text-bg-primary">New</span>
                            @elseif($evaluationStatus === 'read')
                                <span class="badge text-bg-secondary">Read</span>
                            @else
                                <span class="badge text-bg-warning">Needs reply</span>
                            @endif
                        </td>
                        <td>{{ $evaluation->name }}</td>
                        <td>{{ $evaluation->user_level }}</td>
                        <td>{{ $evaluation->content_rating }}</td>
                        <td>{{ $evaluation->design_rating }}</td>
                        <td>{{ $evaluation->functionality_rating }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/admin/evaluations/'.$evaluation->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <form action="{{ url('/admin/evaluations/'.$evaluation->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this evaluation?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-body-secondary py-4">No evaluations found in this group.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
