@extends('layouts.admin')

@section('title', 'Edit Blog Post')

@section('content')

<div class="row">
    <div class="col-md-12">
        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>Edit Blog Post
                    <a href="{{ url('admin/blog/posts') }}" class="btn btn-danger btn-sm text-white float-end">
                        Back
                    </a>
                </h3>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-warning">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ url('admin/blog/post/update/' . $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="medium_description">Medium Description</label>
                        <textarea name="medium_description" class="form-control" rows="3" placeholder="Provide a short description for the post">{{ old('medium_description', $post->medium_description) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content">Content</label>
                        <textarea name="content" class="form-control" rows="4">{{ old('content', $post->content) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="category_id">Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image">Image</label>
                        <input type="file" name="image" class="form-control">
                        @if ($post->image)
                            <img src="{{ asset($post->image) }}" alt="Current Image" width="100" class="mt-2">
                        @endif
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-warning">Update Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
