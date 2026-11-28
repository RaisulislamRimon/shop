@extends('layouts.admin')

@section('title', 'Edit product')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <h1>Edit product</h1>
            <a class="button" href="{{ route('admin.products.index') }}">Back to products</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="form-card">
        @csrf
        @method('PUT')

        @include('admin.products._form')

        <div class="form-actions">
            <button type="submit" class="button button-primary">Save changes</button>
            <a class="button" href="{{ route('admin.products.index') }}">Cancel</a>
        </div>
    </form>
@endsection
