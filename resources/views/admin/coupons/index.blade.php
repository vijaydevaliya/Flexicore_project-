@extends('layouts.admin')

@section('title', 'Manage Coupons')

@section('content')

<div class="row">
    <div class="col-md-12">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card">
            <div class="card-header">
                <h3>Manage Coupons
                    <a href="{{ url('admin/couponCreate') }}" class="btn btn-primary btn-sm text-white float-end">
                        Add Coupon
                    </a>
                </h3>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Discount (%)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coupons as $coupon)
                        <tr data-coupon-id="{{ $coupon->id }}">
                            <td>{{ $coupon->id }}</td>
                            <td>{{ $coupon->code }}</td>
                            <td>{{ $coupon->title }}</td>
                            <td>{{ $coupon->description }}</td>
                            <td>{{ $coupon->discount_percentage }}%</td>
                            <td>
                                <button class="btn btn-sm status-toggle-btn {{ $coupon->is_active ? 'btn-primary' : 'btn-warning' }}" data-coupon-id="{{ $coupon->id }}">
                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td>
                                <a href="{{ url('admin/couponEdit/'.$coupon->id) }}" class="btn btn-sm btn-success">Edit</a>
                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-coupon-id="{{ $coupon->id }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">No Coupons Available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this coupon?
            </div>
            <div class="modal-footer">
                <form id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Yes, Delete it</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.status-toggle-btn').forEach(button => {
        button.addEventListener('click', function() {
            const couponId = this.getAttribute('data-coupon-id');
            const button = this;

            // Send AJAX request to toggle status
            fetch(`/admin/coupons/toggleStatus/${couponId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update button text and style based on status
                    button.textContent = data.is_active ? 'Active' : 'Inactive';
                    button.classList.toggle('btn-primary');
                    button.classList.toggle('btn-warning');
                    // alert(data.message); // Optionally show a success message
                } else {
                    alert('An error occurred while toggling the coupon status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to toggle coupon status');
            });
        });
    });

    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Button that triggered the modal
        const couponId = button.getAttribute('data-coupon-id'); // Extract product ID from data attribute
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/couponDelete/${couponId}`; // Set the form action dynamically
    });
</script>

@endsection
