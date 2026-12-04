@extends('admin.layouts.app')
@section('title', 'Add Teaching record')
@section('content')
<div class="mb-4"><h2 class="h3 mb-1">Add Teaching record</h2><p class="text-body-secondary mb-0">Enter the new record details.</p></div>
<form action="{{ url('/admin/teaching') }}" method="POST" enctype="multipart/form-data" class="card shadow-sm">
    @csrf
    <div class="card-body">@include('admin.teaching._form')</div>
    <div class="card-footer d-flex justify-content-between"><a href="{{ url('/admin/teaching') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary">Save</button></div>
</form>
@endsection
