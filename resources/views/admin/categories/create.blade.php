@extends('layouts.admin')

@section('title', 'New category')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <h1>New category</h1>
            <a class="button" href="{{ route('admin.categories.index') }}">Back to categories</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="form-card">
        @csrf

        @include('admin.categories._form', ['category' => null])

        <div class="form-actions">
            <button type="submit" class="button button-primary">Create category</button>
            <a class="button" href="{{ route('admin.categories.index') }}">Cancel</a>
        </div>
    </form>
@endsection
