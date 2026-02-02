@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
        @if (session('message'))
            <div class="alert alert-success">{{session('message')}}</div>
         @endif
        <div class="card">
            <div class="card-header">
                <h3> Edit Products
                 <a href="{{ url('admin/products/show') }}" class="btn btn-danger btn-sm text-white float-end">
                    BACK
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
                <form action="{{ url('admin/products/'.$product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">
                                Home
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="seoteg-tab" data-bs-toggle="tab" data-bs-target="#seoteg-tab-pane" type="button" role="tab" aria-controls="seoteg-tab-pane" aria-selected="false">
                                SEO Teg's
                            </button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details-tab-pane" type="button" role="tab" aria-controls="details-tab-pane" aria-selected="false">
                                Details
                            </button>
                        </li> --}}
                        <li class="nav-item" role="presentation">
                        <button class="nav-link" id="image-tab" data-bs-toggle="tab" data-bs-target="#image-tab-pane" type="button" role="tab" aria-controls="image-tab-pane" aria-selected="false">
                            Product Image
                        </button>
                        </li>
                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="color-tab" data-bs-toggle="tab" data-bs-target="#color-tab-pane" type="button" role="tab" aria-controls="color-tab-pane" aria-selected="false">
                                Product Color
                            </button>
                            </li> --}}
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade border p-3  show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                            <div class="mb-3">
                                <label>Category</label>
                                <select name="category_id" class="form-control text-white" id="category_id" onchange="fetchSubcategories()">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == $product->category->id ? 'selected' : '' }} >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div class="mb-3">
                                <label>SubCategory</label>
                                <select name="subcategory_id" class="form-control text-white" id="subcategory_id">
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}"
                                            {{ $subcategory->id == $product->subcategory_id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <div class="mb-3">
                                    <label>Product Name</label>
                                    <input type="text" name="name"
                                    value="{{$product->name}}"
                                    class="form-control"/>
                            </div>
                            <div class="mb-3">
                                <label>Product Slug</label>
                                <input type="text"  value="{{$product->slug}}" name="slug" class="form-control"/>
                            </div>
                            {{-- <div class="mb-3">
                                <label>Select Brand</label>
                                <select name="brand" id="brand" class="form-control">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->name }}" {{ $brand->name == $product->brand ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div class="mb-3">
                                <label>Small Description (500 Words)</label>
                                <textarea name="small_description" class="form-control" rows="4">{{$product->small_description}}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4">{{$product->description}}</textarea>
                            </div>
                        </div>
                        <div class="tab-pane fade border p-3" id="seoteg-tab-pane" role="tabpanel" aria-labelledby="seoteg-tab" tabindex="0">
                            <div class="mb-3">
                                <label>Meta Title</label>
                                <input type="text" name="meta_title"  value="{{$product->meta_title}}" class="form-control"/>
                            </div>
                            <div class="mb-3">
                                <label>Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="4">{{$product->meta_description}}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Meta Keyword</label>
                                <textarea name="meta_keyword" class="form-control" rows="4">{{$product->meta_keyword}}</textarea>
                            </div>
                        </div>
                        {{-- <div class="tab-pane fade border p-3" id="details-tab-pane" role="tabpanel" aria-labelledby="details-tab" tabindex="0">
                        <div class="row">
                        <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Original Price</label>
                                    <input type="text" name="original_price" value="{{$product->original_price}}" class="form-control"/>
                                </div>
                            </div>
                            <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Selling Price</label>
                                    <input type="text" name="selling_price" value="{{$product->selling_price}}" class="form-control"/>
                                </div>
                            </div>
                            <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Quantity</label>
                                    <input type="number" name="quantity" value="{{$product->quantity}}" class="form-control"/>
                                </div>
                            </div>
                            <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Trending</label>
                                    <input type="checkbox" name="trending"
                                     {{$product->trending == '1' ? 'checked' : ''}}
                                      style="width:50px; height: 50px;"/>
                                </div>
                            </div>
                            <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Featured</label>
                                    <input type="checkbox" name="featured"
                                     {{$product->featured == '1' ? 'checked' : ''}}
                                      style="width:50px; height: 50px;"/>
                                </div>
                            </div>
                            <div class=" col-md-4">
                                <div class="mb-3">
                                    <label>Status</label>
                                    <input type="checkbox" name="status"
                                    {{$product->status == '1' ? 'checked' : ''}}
                                    style="width:50px; height: 50px;"/>
                                </div>
                            </div>
                        </div>

                        </div> --}}
                        <div class="tab-pane fade border p-3" id="image-tab-pane" role="tabpanel" aria-labelledby="image-tab" tabindex="0">
                            <div class="mb-3">
                                <label>Upload Product Images</label>
                                <input type="file" name="image[]" multiple class="form-control" accept=".png,.jpg,.jpeg" />
                            </div>
                            <div>
                                @if ($product->productImages && count($product->productImages) > 0)
                                    <div class="row">
                                        @foreach ($product->productImages as $image)
                                            <div class="col-md-2">
                                                <div class="position-relative d-inline-block">
                                                    <img src="{{ asset($image->image) }}"
                                                         style="width:80px; height:80px; object-fit: cover;"
                                                         class="border"
                                                         alt="img">

                                                    <a href="{{url('admin/product-image/'.$image->id.'/delete')}}" class="position-absolute top-0 end-0 text-danger"
                                                       style="text-decoration: none; font-size: 18px; margin-top: -10px; margin-right: -10px;" onclick="return confirm('Are you sure you want to delete this image?')" >
                                                        <i class="fa fa-times-circle"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <h5>No Image Added</h5>
                                @endif
                            </div>



                        </div>
                        {{-- <div class="tab-pane fade border p-3" id="color-tab-pane" role="tabpanel" aria-labelledby="color-tab" tabindex="0">
                            <div class="mb-3">
                                <h4>Add Product Color</h4>
                                <label for="">Select Color</label>
                                <div class="row">
                                    @forelse ($colors as $color)
                                    <div class="col-md-3">
                                        <div class="p-2 border mb-3">
                                            Color:
                                            <input type="checkbox" name="colors[{{$color->id}}]" value="{{$color->id}}"> {{$color->name}} <br>
                                            Quantity:
                                            <input
                                                type="number"
                                                name="colorquantity[{{$color->id}}]"
                                                style="width:70px; border:1px solid"
                                                min="0"
                                                pattern="^[0-9]*$"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>

                                    </div>
                                    @empty
                                    <div class="col-md-12">
                                        <h1>No Colors Found</h1>
                                    </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Color Name</th>
                                            <th>Quantity</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($product->productColors as $prodColor)

                                        <tr class="product-color-tr">

                                            <td>
                                                @if ($prodColor->color)
                                                {{$prodColor->color->name}}
                                                @else
                                                No Color Found
                                                @endif
                                            </td>
                                            <td>
                                                <div class="input-group mb-3" style="width:150px">
                                                    <input type="number" name="" id="" value="{{$prodColor->quantity}}" class="productColorQuantity form-control form-control-sm"  min="0"
                                                    pattern="^[0-9]*$"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    <button type="button" value="{{$prodColor->id}}" class="updateProductColorBtn btn btn-success btn-sm text-white">Update</button>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" value="{{$prodColor->id}}" class="deleteProductColorBtn btn btn-danger btn-sm text-white">Delete</button>
                                            </td>
                                        </tr>

                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div> --}}
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
            </form>

            </div>
        </div>
    </div>
</div>




@endsection

@section('scripts')


    <script>
        $(document).ready(function () {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).on('click','.updateProductColorBtn', function () {

                var product_id = "{{$product->id}}"
                var prod_color_id = $(this).val();
                var qty = $(this).closest('.product-color-tr').find('.productColorQuantity').val();

                if (qty === "") {
                    alert("Please enter a valid quantity");
                    return false;
                }

                var data = {
                    'product_id' : product_id,
                    'prod_color_id' : prod_color_id,
                    'qty' : qty

                };

                $.ajax({
                    type: "POST",
                    url: "/admin/product-color/"+prod_color_id,
                    data: data,
                    dataType: "json",
                    success: function (response) {
                        alert(response.message)
                    }
                });

            });

            $(document).on('click','.deleteProductColorBtn', function () {

                var prod_color_id = $(this).val();
                var thisClick  = $(this);

                if (confirm("Are you sure you want to delete this product color?")) {
                $.ajax({
                    type: "GET",
                    url: "/admin/product-color/"+prod_color_id+"/delete",
                    dataType: "json",
                    success: function (response) {
                            thisClick.closest('.product-color-tr').remove();
                            alert(response.message);

                    }
                });
            }


            });

            $('#subcategory_id').change(function () {
            var subcategory_id = $(this).val();
            if (subcategory_id) {
                $.ajax({
                    url: "/admin/products/fetch-brands/" + subcategory_id,
                    type: "GET",
                    dataType: "json",
                    success: function (response) {
                        var selectedBrand = '{{ $product->brand }}'; // Keep the previously selected brand
                        $('#brand').empty(); // Clear previous options
                        $.each(response.brands, function (key, brand) {
                            var isSelected = (brand.name === selectedBrand) ? 'selected' : '';
                            $('#brand').append('<option value="' + brand.name + '" ' + isSelected + '>' + brand.name + '</option>');
                        });
                    }
                });
            } else {
                $('#brand').empty().append('<option value="">Select Brand</option>');
            }
        });

        // Auto-select brand if subcategory is already set (when editing)
        var selectedSubcategory = $('#subcategory_id').val();
        if (selectedSubcategory) {
            $('#subcategory_id').trigger('change'); // Trigger AJAX call
        }

        });

        function fetchSubcategories() {
    var categoryId = $('#category_id').val();

    $.ajax({
        url: '/admin/products/fetch-subcategories/' + categoryId, // Your route for fetching subcategories
        type: 'GET',
        success: function (response) {
            var subcategorySelect = $('#subcategory_id');
            subcategorySelect.empty(); // Clear existing subcategories
            subcategorySelect.append('<option value="">--Select SubCategory--</option>');

            // Add new subcategories to the dropdown
            $.each(response.subcategories, function(index, subcategory) {
                subcategorySelect.append('<option value="' + subcategory.id + '">' + subcategory.name + '</option>');
            });

            // Optionally, select the current subcategory
            if (response.selectedSubcategory) {
                subcategorySelect.val(response.selectedSubcategory);
            }
        }
    });
}

    </script>

@endsection

