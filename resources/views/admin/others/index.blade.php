@extends('admin.layouts.app')
@section('title', 'Others')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h3 mb-1">Others</h2>
        <p class="text-body-secondary mb-0">Manage Family, Achievements and Interests content.</p>
    </div>
    <a href="{{ url('/admin/others/create') }}" class="btn btn-primary">Add new</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Category</th><th>Title</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($others ?? [] as $other)
                        <tr><td>{{ $other->id }}</td><td>{{ $other->category }}</td><td>{{ $other->title }}</td><td>{{ $other->event_date?->format('Y-m-d') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ url('/admin/others/'.$other->id.'/edit') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ url('/admin/others/'.$other->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-body-secondary py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
