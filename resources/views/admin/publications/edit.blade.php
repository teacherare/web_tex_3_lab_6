@extends('admin.layouts.app')
@section('title', 'Edit Publication')
@section('content')
<div class="mb-4"><h2 class="h3 mb-1">Edit Publication</h2><p class="text-body-secondary mb-0">Update the selected record.</p></div>
<form action="{{ url('/admin/publications/'.($publication->id ?? '')) }}" method="POST" enctype="multipart/form-data" class="card shadow-sm">
    @csrf
    @method('PUT')
    <div class="card-body">@include('admin.publications._form')</div>
    <div class="card-footer d-flex justify-content-between"><a href="{{ url('/admin/publications') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary">Update</button></div>
</form>
@endsection
