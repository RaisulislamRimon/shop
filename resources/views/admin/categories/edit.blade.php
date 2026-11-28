@extends('layouts.admin')

@section('title', 'Edit category')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <h1>Edit category</h1>
            <a class="button" href="{{ route('admin.categories.index') }}">Back to categories</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="form-card">
        @csrf
        @method('PUT')

        @include('admin.categories._form')

        <div class="form-actions">
            <button type="submit" class="button button-primary">Save changes</button>
            <a class="button" href="{{ route('admin.categories.index') }}">Cancel</a>
        </div>
    </form>
@endsection
