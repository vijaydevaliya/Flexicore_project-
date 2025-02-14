<!-- Brand Add Modal -->
<div wire:ignore.self class="modal fade" id="addbrandModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Add Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div wire:loading class="p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              Loading...
        </div>

        <div wire:loading.remove>
            <form wire:submit.prevent="storeBrand">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="">Select Category</label>
                        <select wire:model.defer="category_id" id="category_id" class="form-control text-white category-select" required>
                            <option value="">--Select Category--</option>
                            @foreach ($categories as $categoryItem)
                                <option value="{{$categoryItem->id}}"> {{$categoryItem->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="">Select Subcategory</label>
                        <select wire:model.defer="subcategory_id" id="subcategory_id" class="form-control text-white" required>
                            <option value="">--Select Subcategory--</option>
                            {{-- @if($subcategories)
                                @foreach ($subcategories as $subcategoryItem)
                                    <option value="{{ $subcategoryItem->id }}">{{ $subcategoryItem->name }}</option>
                                @endforeach
                            @endif --}}
                        </select>
                        <span class="text-danger">@error('subcategory_id') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Brand Name</label>
                        <input type="text" wire:model.defer="name" class="form-control">
                        <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Brand Slug</label>
                        <input type="text" wire:model.defer="slug" class="form-control">
                        <span class="text-danger">@error('slug') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Status</label><br>
                        <input type="Checkbox" wire:model.defer="status"> Checked = Hidden, Unchecked = Visible
                        <span class="text-danger">@error('status') {{ $message }} @enderror</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
      </div>
    </div>
</div>

<!-- Brand Update Modal -->
<!-- Update Brand Modal -->
<div wire:ignore.self class="modal fade" id="updatebrandModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Update Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div wire:loading class="p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              Loading...
        </div>

        <div wire:loading.remove>
            <form wire:submit.prevent="updateBrand">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="">Select Category</label>
                        <select wire:model.defer="category_id" id="update_category_id" class="form-control text-white category-select" required>
                            <option value="">--Select Category--</option>
                            @foreach ($categories as $categoryItem)
                                <option value="{{$categoryItem->id}}" {{ $categoryItem->id == $category_id ? 'selected' : '' }}>{{$categoryItem->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="">Select Subcategory</label>
                        <select wire:model.defer="subcategory_id" id="update_subcategory_id" class="form-control text-white" required>
                            <option value="">--Select Subcategory--</option>
                            {{-- <option value="{{$subcategory->id}}">{{$subcategory->name}}</option> --}}
                        </select>
                        <span class="text-danger">@error('subcategory_id') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Brand Name</label>
                        <input type="text" wire:model.defer="name" class="form-control">
                        <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Brand Slug</label>
                        <input type="text" wire:model.defer="slug" class="form-control">
                        <span class="text-danger">@error('slug') {{ $message }} @enderror</span>
                    </div>
                    <div class="mb-3">
                        <label>Status</label><br>
                        <input type="Checkbox" wire:model.defer="status"> Checked = Hidden, Unchecked = Visible
                        <span class="text-danger">@error('status') {{ $message }} @enderror</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
      </div>
    </div>
</div>


<!-- Brand Delete Modal -->
<div wire:ignore.self class="modal fade" id="deletebrandModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Delete Brand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div wire:loading class="p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              Loading...
        </div>

        <div wire:loading.remove>
            <form wire:submit.prevent="destroyBrand">
                <div class="modal-body">
                    <h4>Are you sure you want to delete this data?</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Yes, Delete it.</button>
                </div>
            </form>
        </div>
      </div>
    </div>
</div>

<script>
    $(document).ready(function() {
    // Triggered when category is selected
    $('#category_id').change(function() {
        var categoryId = $(this).val(); // Get selected category ID

        if (categoryId) {
            // Make an AJAX request to fetch subcategories
            $.ajax({
                url: '{{ url('admin/products/get-subcategories') }}',
                type: 'GET',
                data: { category_id: categoryId },
                success: function(response) {
                    // Clear the subcategory dropdown
                    $('#subcategory_id').html('<option value="">--Select Subcategory--</option>');

                    // Loop through the response and populate the subcategory dropdown
                    $.each(response, function(index, subcategory) {
                        $('#subcategory_id').append('<option value="' + subcategory.id + '">' + subcategory.name + '</option>');
                    });

                    // Ensure the selected subcategory is selected in edit mode
                    @if(isset($subcategory_id))
                        $('#subcategory_id').val({{ $subcategory_id }}).trigger('change');
                    @endif
                }
            });
        } else {
            // If no category is selected, reset the subcategory dropdown
            $('#subcategory_id').html('<option value="">--Select Subcategory--</option>');
        }
    });

    $('#update_category_id').change(function() {
        var categoryId = $(this).val(); // Get selected category ID

        if (categoryId) {
            // Make an AJAX request to fetch subcategories
            $.ajax({
                url: '{{ url('admin/products/get-subcategories') }}',
                type: 'GET',
                data: { category_id: categoryId },
                success: function(response) {
                    // Clear the subcategory dropdown
                    $('#update_subcategory_id').html('<option value="">--Select Subcategory--</option>');

                    // Loop through the response and populate the subcategory dropdown
                    $.each(response, function(index, subcategory) {
                        $('#update_subcategory_id').append('<option value="' + subcategory.id + '">' + subcategory.name + '</option>');
                    });

                    // Set the selected subcategory for editing
                    @if(isset($subcategory_id))
                        $('#update_subcategory_id').val({{ $subcategory_id }});
                    @endif
                }
            });
        } else {
            // If no category is selected, reset the subcategory dropdown
            $('#update_subcategory_id').html('<option value="">--Select Subcategory--</option>');
        }
    });

    // Trigger the category change event when the update modal is opened
    $('#updatebrandModal').on('shown.bs.modal', function () {
        var categoryId = $('#update_category_id').val(); // Get the current category ID

        if (categoryId) {
            // Manually trigger category change to load subcategories for editing
            $('#update_category_id').trigger('change');
        }
    });
});



</script>

