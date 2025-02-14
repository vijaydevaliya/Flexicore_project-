<div>

     @include('livewire.admin.brand.modal-form')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    @if (session('message'))
                    <h5 class="alert alert-success">{{ session('message') }}</h5>
                @endif
                    <h4>
                        Brand List
                        <a href="#" data-bs-toggle="modal" data-bs-target="#addbrandModal" wire:click="resetInput()" class="btn btn-sm btn-primary float-end">Add Brands</a>
                    </h4>
                </div>
                <div class="card-body table-responsive">
                    <table id="Table" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>SubCategory</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($brands as $brand)
                            <tr>
                                <td>{{ $brand->id }}</td>
                                <td>{{$brand->name}}</td>
                                <td>
                                    @if ($brand->category)
                                        {{$brand->category->name}}
                                    @else
                                    No Category
                                    @endif
                                </td>
                                <td>
                                    @if ($brand->subcategory)
                                        {{$brand->subcategory->name}}
                                    @else
                                    No SubCategory
                                    @endif
                                </td>
                                <td>{{$brand->slug}}</td>
                                <td>{{$brand->status == '1' ? 'Hidden' : 'Visible'}}</td>
                                <td>
                                    <a href="#" wire:click="editBrand({{$brand->id}})" data-bs-toggle="modal" data-bs-target="#updatebrandModal" class="btn btn-sm btn-success">Edit</a>
                                    <a href="#" wire:click="deleteBrand({{$brand->id}})" data-bs-toggle="modal" data-bs-target="#deletebrandModal" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">No Brands Found</td>
                            </tr>

                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>


@push('script')
<script>

    window.addEventListener('closeModal', event => {
        $('#addbrandModal').modal('hide');
        $('#updatebrandModal').modal('hide');
        $('#deletebrandModal').modal('hide');
    });


    $('#addbrandModal, #updatebrandModal, #deletebrandModal').on('hidden.bs.modal', function () {

        Livewire.dispatch('resetInput');
    });


</script>
@endpush
