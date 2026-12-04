@extends('auth.layout')

@section('auth_content')

<h2>Verify your email</h2>

<div class="alert alert-success">
    Your account has been created successfully.
</div>

<p>
    Your email address:
    <strong>{{ $user->email }}</strong>
</p>

<p>
    Your email address has not been verified yet.
</p>

<form method="POST"
    action="{{ route('verification.verify') }}">

    @csrf

    <label for="code" class="form-label">
        Enter verification code
    </label>

    <input type="text"
        id="code"
        name="code"
        class="form-control mb-3"
        inputmode="numeric"
        autocomplete="one-time-code"
        pattern="[0-9]{6}"
        maxlength="6"
        required>

    <button type="submit" class="btn btn-primary">
        Verify email
    </button>

</form>

<hr>

<p>Didn't receive the code?</p>

<form method="POST"
    action="{{ route('verification.resend') }}"
    class="mb-3">

    @csrf

    <button type="submit" class="btn btn-outline-primary">
        Resend code
    </button>

</form>

<a href="{{ route('stud') }}"
    class="btn btn-secondary">
    Back to Students
</a>

@endsection