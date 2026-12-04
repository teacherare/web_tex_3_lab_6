@extends('admin.layouts.app')
@section('title', 'Messages')
@section('content')
@php
    $allMessages = collect($messages ?? []);
    $activeStatus = request('status', 'all');
    $filteredMessages = $activeStatus === 'all'
        ? $allMessages
        : $allMessages->filter(fn ($item) => ($item->status ?? 'new') === $activeStatus);

    $statusLabels = [
        'new' => 'New',
        'read' => 'Read',
        'needs_reply' => 'Needs reply',
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h2 class="h3 mb-1">Messages</h2>
        <p class="text-body-secondary mb-0">Review and organize messages submitted from the public Connection page.</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ url('/admin/messages') }}" class="btn {{ $activeStatus === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">All <span class="badge text-bg-light">{{ $allMessages->count() }}</span></a>
            @foreach($statusLabels as $statusKey => $statusLabel)
                <a href="{{ url('/admin/messages') }}?status={{ $statusKey }}" class="btn {{ $activeStatus === $statusKey ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $statusLabel }}
                    <span class="badge text-bg-light">{{ $allMessages->filter(fn ($item) => ($item->status ?? 'new') === $statusKey)->count() }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Status</th><th>Name</th><th>Email</th><th>Relationship</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($filteredMessages as $message)
                    @php $messageStatus = $message->status ?? 'new'; @endphp
                    <tr>
                        <td>{{ $message->id }}</td>
                        <td>
                            @if($messageStatus === 'new')
                                <span class="badge text-bg-primary">New</span>
                            @elseif($messageStatus === 'read')
                                <span class="badge text-bg-secondary">Read</span>
                            @else
                                <span class="badge text-bg-warning">Needs reply</span>
                            @endif
                        </td>
                        <td>{{ $message->name }} {{ $message->surname }}</td>
                        <td>{{ $message->email }}</td>
                        <td>{{ $message->relationship }}</td>
                        <td>{{ $message->created_at }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/admin/messages/'.$message->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <form action="{{ url('/admin/messages/'.$message->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this message?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-body-secondary py-4">No messages found in this group.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
