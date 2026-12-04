@extends('auth.layout')

@section('auth_content')

<h2>Email verified</h2>

<div class="alert alert-success">
    Your email address has been successfully verified.
</div>

<a href="{{ route('student.login') }}"
   class="btn btn-success">
    Sign in
</a>
<a href="{{ route('stud') }}"
   class="btn btn-primary">
    Back to Students
</a>


@endsection