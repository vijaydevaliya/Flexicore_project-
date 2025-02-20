<div wire:key="reviews-table">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    @if (session('message'))
                        <h5 class="alert alert-success">{{ session('message') }}</h5>
                    @endif
                    <h4>Product Reviews</h4>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Product</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $review)
                                <tr wire:key="review-{{ $review->id }}">
                                    <td>{{ $review->id }}</td>
                                    <td>{{ $review->user->name }}</td>
                                    <td class="product-name">{{ $review->product->name }}</td>
                                    <td>{{ $review->rating }} ⭐</td>
                                    <td>{{ $review->review }}</td>
                                    <td>
                                        <span class="badge status-badge {{ $review->approved ? 'bg-success' : 'bg-warning' }}"
                                            data-review-id="{{ $review->id }}">
                                            {{ $review->approved ? 'Approved' : 'Disapproved' }}
                                        </span>
                                    </td>
                                    <td>

                                        @if ($review->approved)
                                        <a href="#" wire:click.prevent="disapprove({{ $review->id }})" class="btn btn-sm btn-warning">Disapprove</a>
                                        @endif

                                        @if (!$review->approved)
                                        <a href="#" wire:click.prevent="approve({{ $review->id }})" class="btn btn-sm btn-success">Approve</a>
                                        @endif

                                        <a href="#" wire:click.prevent="deleteReview({{ $review->id }})" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">No Reviews Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('style')
<style>
    .product-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px; /* Adjust this to fit the container or your design */
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('reviewUpdatedApprove', function (event) {
    const reviewId = event.detail.reviewId; // Access the reviewId from event.detail
    const badgeElement = document.querySelector(`.status-badge[data-review-id="${reviewId}"]`);

    if (badgeElement) {
        // Update badge for approval
        badgeElement.classList.remove('bg-warning');
        badgeElement.classList.add('bg-success');
        badgeElement.textContent = 'Approved';

        console.log('Review Approved:', reviewId);
    } else {
        console.error('Badge element not found for reviewId:', reviewId);
    }
});

document.addEventListener('reviewUpdatedDisapprove', function (event) {
    const reviewId = event.detail.reviewId; // Access the reviewId from event.detail
    const badgeElement = document.querySelector(`.status-badge[data-review-id="${reviewId}"]`);

    if (badgeElement) {
        // Update badge for disapproval
        badgeElement.classList.remove('bg-success');
        badgeElement.classList.add('bg-warning');
        badgeElement.textContent = 'Disapproved';

        console.log('Review Disapproved:', reviewId);
    } else {
        console.error('Badge element not found for reviewId:', reviewId);
    }
});

document.addEventListener('reviewDeleted', function (event) {
    const reviewId = event.detail.reviewId; // Access the reviewId from event.detail
    const rowElement = document.querySelector(`tr[wire\\:key="review-${reviewId}"]`);
    if (rowElement) {
        rowElement.remove();
        console.log('Review Deleted:', reviewId);
    } else {
        console.error('Row element not found for reviewId:', reviewId);
    }
});

</script>
@endsection
