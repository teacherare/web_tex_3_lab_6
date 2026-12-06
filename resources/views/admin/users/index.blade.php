@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
<h2 class="mb-3">Users</h2>
<p class="text-muted">Manage user roles and account status.</p>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Email verified</th>
                    <th>Role / account status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }} {{ $user->surname }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if ($user->hasVerifiedEmail())
                                <span class="badge bg-success">Verified</span>
                            @else
                                <span class="badge bg-secondary">Not verified</span>
                            @endif
                        </td>
                        <td>
                            @if (in_array($user->role, ['standard_user', 'extended_user'], true))
                                <form method="POST" action="{{ route('admin.users.update', $user) }}"
                                      class="d-flex flex-wrap align-items-end gap-2">
                                    @csrf
                                    @method('PATCH')

                                    <div>
                                        <label class="form-label small" for="role-{{ $user->id }}">Role</label>
                                        <select id="role-{{ $user->id }}" name="role" class="form-select form-select-sm" required>
                                            <option value="standard_user" @selected($user->role === 'standard_user')>Standard user</option>
                                            <option value="extended_user" @selected($user->role === 'extended_user')>User with extended privileges</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label small" for="active-{{ $user->id }}">Account</label>
                                        <select id="active-{{ $user->id }}" name="is_active" class="form-select form-select-sm" required>
                                            <option value="1" @selected($user->is_active)>Active</option>
                                            <option value="0" @selected(!$user->is_active)>Inactive</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                </form>
                            @else
                                <div>{{ $user->role === 'admin' ? 'Administrator' : $user->role }}</div>
                                <small class="text-muted">{{ $user->is_active ? 'Active' : 'Inactive' }} — read only</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $users->links('pagination::bootstrap-5') }}
</div>
@endsection
