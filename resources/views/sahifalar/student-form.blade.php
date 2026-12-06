@extends('auth.layout')

@section('auth_content')

<h2 class="mb-3">{{ $student ? 'Edit your information' : 'Submit your information' }}</h2>

@if ($student)
    <div class="alert alert-secondary">
        Status: {{ ucfirst($student->status) }}
        @if ($student->status === 'rejected' && $student->rejection_reason)
            <p class="mb-0">{{ $student->rejection_reason }}</p>
        @endif
    </div>
@endif

@if (auth()->user()->role === 'standard_user')
    <p>New or updated information requires administrator approval.</p>
@endif

<form method="POST" action="{{ route('student.store') }}"
      enctype="multipart/form-data">
    @csrf

    @include('admin.students._form', ['student' => $student])

    <div class="form-check my-3">
        <input class="form-check-input" type="checkbox" name="publish_consent"
               id="publish_consent" value="1" @checked(old('publish_consent')) required>
        <label class="form-check-label" for="publish_consent">
            I agree to the publication of the submitted information and photos.
        </label>
    </div>

    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="{{ route('stud') }}">Back to Students</a>
</form>

@endsection
