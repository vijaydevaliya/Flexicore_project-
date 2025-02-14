<div>
    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Category Delete</h5>
                        <button type="button" class="btn-close" wire:click="$set('showDeleteModal', false)" aria-label="Close"></button>
                    </div>

                    <form wire:submit.prevent="destroySubcategory">
                        <div class="modal-body">
                            <h6>Are you sure you want to delete this data?</h6>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('showDeleteModal', false)">Close</button>
                            <button type="submit" class="btn btn-primary">Yes, Delete it.</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif




    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    @if (session('message'))
                        <h5 class="alert alert-success">{{ session('message') }}</h5>
                    @endif

                    <h3>
                        SubCategory
                        <a href="{{ url('admin/subCategory/createSubcategory') }}" class="btn btn-sm btn-primary float-end">Add SubCategory</a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table id="Table" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subcategories as $subcategory)
                                <tr>
                                    <td>{{ $subcategory->id }}</td>
                                    <td>{{ $subcategory->name }}</td>
                                    <td>{{ $subcategory->category->name }}</td>
                                    <td>{{ $subcategory->status == '1' ? 'Hidden' : 'Visible' }}</td>
                                    <td>
                                        <a href="{{ url('admin/subCategory/' . $subcategory->id . '/edit') }}" class="btn btn-success">Edit</a>
                                        <button wire:click="deleteSubcategory({{ $subcategory->id }})" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
