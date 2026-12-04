@extends('admin.layouts.app')
@section('title', 'Publications')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h3 mb-1">Publications</h2>
        <p class="text-body-secondary mb-0">Manage journal articles, conference papers, books and other publications.</p>
    </div>
    <a href="{{ url('/admin/publications/create') }}" class="btn btn-primary">Add new</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Type</th><th>Title</th><th>Source</th><th>Year</th><th>Indexed database</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($publications ?? [] as $publication)
                        <tr>
                            <td>{{ $publication->id }}</td>
                            <td>{{ $publication->category }}</td>
                            <td>{{ $publication->title }}</td>
                            <td>{{ $publication->source }}</td>
                            <td>{{ $publication->year }}</td>
                            <td>{{ $publication->indexed_database ?? '' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ url('/admin/publications/'.$publication->id.'/edit') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ url('/admin/publications/'.$publication->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-body-secondary py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
