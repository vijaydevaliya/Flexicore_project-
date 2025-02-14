@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
         @if (session('message'))
            <div class="alert alert-success">{{session('message')}}</div>
         @endif
        <div class="card">
            <div class="card-header">
                <h3>Add Section
                 <a href="{{ url('admin/about/') }}" class="btn btn-danger btn-sm text-white float-end">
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
                <form action="{{url ('admin/about/store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="content">Content</label>
                        <textarea name="content" id="content" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="style">Section Style</label>
                        <select name="style" id="style" class="form-control">
                            <option value="1">Style 1</option>
                            <option value="2">Style 2</option>
                            <option value="3">Style 3</option>
                            <option value="4">Style 4</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image">Image (optional)</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>

                    <div class="mb-3">
                       <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
