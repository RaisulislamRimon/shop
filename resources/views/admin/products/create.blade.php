@extends('layouts.admin')

@section('title', 'New product')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <h1>New product</h1>
            <a class="button" href="{{ route('admin.products.index') }}">Back to products</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="form-card">
        @csrf

        @include('admin.products._form', ['product' => null])

        <div class="form-actions">
            <button type="submit" class="button button-primary">Create product</button>
            <a class="button" href="{{ route('admin.products.index') }}">Cancel</a>
        </div>
    </form>
@endsection
