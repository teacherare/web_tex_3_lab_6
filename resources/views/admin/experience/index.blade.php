@extends('admin.layouts.app')
@section('title', 'Experience')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h3 mb-1">Experience</h2>
        <p class="text-body-secondary mb-0">Manage main and additional professional experience.</p>
    </div>
    <a href="{{ url('/admin/experience/create') }}" class="btn btn-primary">Add new</a>
</div>
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Organization</th>
                        <th>Position</th>
                        <th>Period</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($experiences ?? [] as $experience)
                    <tr>
                        <td>{{ $experience->id }}</td>
                        <td>{{ $experience->category }}</td>
                        <td>{{ $experience->organization }}</td>
                        <td>{{ $experience->position }}</td>
                        <td>
                            {{ $experience->start_date?->format('Y-m-d') }} - 
                            {{ $experience->is_current 
                              ? 'Present'
                              : ($experience->end_date?->format('Y-m-d') ?? '') 
                            }}


                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ url('/admin/experience/'.$experience->id.'/edit') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ url('/admin/experience/'.$experience->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">No records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection