@extends('admin.layouts.app')
@section('title', 'Message details')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h3 mb-1">Message details</h2>
        <p class="text-body-secondary mb-0">Submitted from the public Connection page.</p>
    </div>
    <a href="{{ url('/admin/messages') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header"><strong>Message status</strong></div>
    <div class="card-body">
        <form action="{{ url('/admin/messages/'.($message->id ?? '')) }}" method="POST" class="row g-2 align-items-end">
            @csrf
            @method('PATCH')
            <div class="col-md-6">
                <label class="form-label">Status</label>
                @php $messageStatus = $message->status ?? 'new'; @endphp
                <select name="status" class="form-select">
                    <option value="new" @selected($messageStatus === 'new')>New</option>
                    <option value="read" @selected($messageStatus === 'read')>Read</option>
                    <option value="needs_reply" @selected($messageStatus === 'needs_reply')>Needs reply</option>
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
            <dt class="col-sm-3">Name</dt><dd class="col-sm-9">{{ $message->name ?? '' }} {{ $message->surname ?? '' }}</dd>
            <dt class="col-sm-3">Relationship</dt><dd class="col-sm-9">{{ $message->relationship ?? '' }}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $message->email ?? '' }}</dd>
            <dt class="col-sm-3">Social media</dt><dd class="col-sm-9">{{ $message->social_media_type ?? '' }} — {{ $message->social_media_url ?? '' }}</dd>
            <dt class="col-sm-3">Phone</dt><dd class="col-sm-9">{{ $message->phone ?? '' }}</dd>
            <dt class="col-sm-3">Message</dt><dd class="col-sm-9">{!! nl2br(e($message->message ?? '')) !!}</dd>
            <dt class="col-sm-3">Photo path</dt><dd class="col-sm-9">{{ $message->photo ?? '' }}</dd>
            <dt class="col-sm-3">Attachment path</dt><dd class="col-sm-9">{{ $message->attachment ?? '' }}</dd>
        </dl>
    </div>
</div>
@endsection
