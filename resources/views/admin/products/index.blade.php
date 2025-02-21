@extends('layouts.admin')

@section('title','Products')


@section('content')

<div class="row">
    <div class="col-md-12">
         @if (session('message'))
            <div class="alert alert-success">{{session('message')}}</div>
         @endif
        <div class="card">
            <div class="card-header">
                <h3>Products
                 <a href="{{ url('admin/products/createProduct') }}" class="btn btn-primary btn-sm text-white float-end">
                    ADD Products
                </a>
                </h3>
            </div>
            <div class="card-body table-responsive">
                <table id="Table" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Subcategory</th>
                            <th>Brand</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr>
                            <td>{{$product->id}}</td>
                            <td>
                                @if ($product->category)
                                {{$product->category->name}}
                                @else
                                No Category
                                @endif
                            </td>
                            <td>
                                @if ($product->subcategory)
                                {{$product->subcategory->name}}
                                @else
                                No SubCategory
                                @endif
                            </td>
                            <td>{{$product->brand}}</td>

                            <td class="product-name">{{$product->name}}</td>
                            <td>{{$product->selling_price}}</td>
                            <td>{{$product->quantity}}</td>
                            <td>{{$product->status == '1' ? 'Hidden' : 'Visible'}}</td>
                            <td>
                                <a href="{{url('admin/products/'.$product->id.'/edit')}}" class="btn btn-sm btn-success">Edit</a>
                                {{-- <a href="{{url('admin/products/'.$product->id.'/delete')}}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a> --}}
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-product-id="{{ $product->id }}">
                                    Delete
                                </button>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">No Products Available</td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this product?
            </div>
            <div class="modal-footer">
                <form id="deleteForm" action="" method="GET">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Yes, Delete it</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const productId = button.getAttribute('data-product-id');
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/products/${productId}/delete`;
    });
</script>

@endsection

<style>
    .product-name {
        white-space: nowrap; /* Prevents the text from wrapping to the next line */
        overflow: hidden; /* Hides the overflowed text */
        text-overflow: ellipsis; /* Adds the ellipsis (...) at the end of the text */
        max-width: 150px; /* Adjust this value according to your layout */
    }
</style>
