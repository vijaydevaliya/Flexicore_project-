@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div>
    <!-- Session message -->
    @if (session('message'))
        <h5 class="alert alert-success">{{ session('message') }}</h5>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>
                        Products
                        <a href="{{ url('admin/products/createProduct') }}" class="btn btn-sm btn-primary float-end">Add Product</a>
                    </h3>
                </div>

                <div class="card-body table-responsive">
                    <table id="Table" class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                {{-- <th>Subcategory</th>
                                <th>Brand</th>
                                <th>Original Price</th>
                                <th>Selling Price</th>
                                <th>Qty</th> --}}
                                <th>Status</th>
                                <th style="width: 160px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>

                                    <td style="width: 90px;">
                                        @php
                                            $img = $product->productImages->first()->image ?? null;
                                        @endphp

                                        @if($img)
                                            <img src="{{ asset($img) }}" alt="{{ $product->name }}" style="width:70px;height:70px;object-fit:cover;border-radius:4px;">
                                        @else
                                           <h3>No Image Found!</h3>
                                        @endif
                                    </td>

                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->Category->name ?? '-' }}</td>
                                    {{-- <td>{{ $product->subcategory->name ?? '-' }}</td>
                                    <td>{{ $product->brand ?? '-' }}</td>
                                    <td>${{ number_format((float)$product->original_price, 2) }}</td>
                                    <td>${{ number_format((float)$product->selling_price, 2) }}</td>
                                    <td>{{ $product->quantity }}</td> --}}
                                    <td>{{ $product->status == '1' ? 'Hidden' : 'Visible' }}</td>

                                    <td>

                                        <a href="{{ url('admin/products/' . $product->id . '/edit') }}" class="btn btn-sm btn-success mb-1">Edit</a>

                                        <!-- Delete button triggers modal; confirmed action will redirect to your GET delete route -->
                                        <button class="btn btn-sm btn-danger mb-1 btn-delete-product" data-id="{{ $product->id }}" data-name="{{ $product->name }}">
                                            Delete
                                        </button>
                                        <!-- Optional: view product (if you implement a route for viewing) -->
                                        {{-- <a href="{{ url('/products/' . $product->id) }}" class="btn btn-sm btn-info mb-1">View</a> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination links (works if controller uses paginate) --}}
                    @if(method_exists($products, 'links'))
                        <div class="mt-3">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Delete Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <p>Are you sure you want to delete <strong id="productToDeleteName">this product</strong>?</p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button id="confirmDeleteBtn" type="button" class="btn btn-danger">Yes, Delete it.</button>
        </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btn-delete-product');
    const deleteModalEl = document.getElementById('deleteProductModal');
    const deleteModal = new bootstrap.Modal(deleteModalEl);
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const productNameEl = document.getElementById('productToDeleteName');

    let deleteUrl = null; // will hold the dynamic delete URL

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name || 'this product';

            // show product name
            productNameEl.textContent = name;

            // IMPORTANT: include the 'admin' prefix because your route is admin/products/{id}/delete
            deleteUrl = "{{ url('/admin/products') }}/" + id + "/delete";

            deleteModal.show();
        });
    });

    confirmDeleteBtn.addEventListener('click', function () {
        if (deleteUrl) {
            // redirect to your GET delete route
            window.location.href = deleteUrl;
        }
    });
});
</script>
@endsection


