@extends('admin.layouts.app')
@section('title', 'Add Education')
@section('content')
<div class="mb-4"><h2 class="h3 mb-1">Add Education</h2><p class="text-body-secondary mb-0">Enter the new record details.</p></div>
<form action="{{ url('/admin/education') }}" method="POST" class="card shadow-sm">
    @csrf
    <div class="card-body">@include('admin.education._form')</div>
    <div class="card-footer d-flex justify-content-between"><a href="{{ url('/admin/education') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary">Save</button></div>
</form>
@endsection
