@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>
                    Edit Subcategory
                    <a href="{{url ('admin/subCategory/Index')}}" class="btn btn-sm btn-danger text-white float-end">BACK</a>
                </h3>
            </div>
            <div class="card-body">
                <form action="{{url ('admin/subCategory/'.$subcategory->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter name" value="{{$subcategory->name}}" >
                            @error('name')
                                <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Slug</label>
                            <input type="text" name="slug" class="form-control" placeholder="Enter slug" value="{{$subcategory->slug}}" >
                            @error('slug')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Category</label>
                            <select name="category_id" class="form-control text-white">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{$category->id == $subcategory->category->id ?'selected' : ''}}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter description" >{{$subcategory->description}}</textarea>
                            @error('description')
                            <small class="text-danger">{{$message}}</small>
                             @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" />
                            <img src="{{asset($subcategory->image)}}" alt="" width="60px" height="60px">
                            @error('image')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Banner</label>
                            <input type="file" name="banner" class="form-control" />
                            <img src="{{asset($subcategory->banner)}}" alt="" width="60px" height="60px">
                            @error('banner')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <div>
                                <input type="checkbox" name="status" id="status" {{$subcategory->status == '1' ? 'checked': ''}}>
                                <label for="status">Active</label>
                            </div>
                        </div>

                        <h4 class="mt-4">SEO Tags</h4>

                        <div class="col-md-6 mb-3">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="Enter meta title" value="{{$subcategory->meta_title}}">
                            @error('meta_title')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Meta Keyword</label>
                            <input type="text" name="meta_keyword" class="form-control" placeholder="Enter meta keyword" value="{{$subcategory->meta_keyword}}">
                            @error('meta_keyword')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="4" placeholder="Enter meta description">{{$subcategory->meta_description}}</textarea>
                            @error('meta_description')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
