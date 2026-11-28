@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <div>
                <h1>Categories</h1>
                <p class="muted">Group products so customers can browse more easily.</p>
            </div>
            <a class="button button-primary" href="{{ route('admin.categories.create') }}">New category</a>
        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="empty-state">
            <h2>No categories yet</h2>
            <p>Create a category and assign products to it.</p>
            <a class="button button-primary mt-1" href="{{ route('admin.categories.create') }}">New category</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td class="muted">{{ $category->slug }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-small" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          onsubmit="return confirm('Delete this category? Its products will become uncategorised.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-small button-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
