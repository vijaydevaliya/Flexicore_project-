<div>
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
                    <table id="Table" class="table table-bordered table-hover">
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
                        <tbody wire:poll>
                            @forelse ($reviews as $review)
                                <tr wire:key="review-{{ $review->id }}">
                                    <td>{{ $review->id }}</td>
                                    <td>{{ $review->user->name }}</td>
                                    <td>{{ $review->product->name }}</td>
                                    <td>{{ $review->rating }} ⭐</td>
                                    <td>{{ $review->review }}</td>
                                    <td>
                                        <span class="badge {{ $review->approved ? 'bg-success' : 'bg-warning' }}">
                                            {{ $review->approved ? 'Approved' : 'Disapproved' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" wire:click.prevent="approve({{ $review->id }})" class="btn btn-sm btn-success">Approve</a>
                                        <a href="#" wire:click.prevent="disapprove({{ $review->id }})" class="btn btn-sm btn-warning">Disapprove</a>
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


