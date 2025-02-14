@extends('layouts.admin')


@section('title','Colors')


@section('content')

<div class="row">
    <div class="col-md-12">
         @if (session('message'))
            <div class="alert alert-success">{{session('message')}}</div>
         @endif
        <div class="card">
            <div class="card-header">
                <h3>Colors List
                 <a href="{{ url('admin/colors/createColor') }}" class="btn btn-primary btn-sm text-white float-end">
                    ADD Color
                </a>
                </h3>
            </div>
            <div class="card-body table-responsive">
                <table id="Table" class="table table-borderd table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Color</th>
                            <th>Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    </tbody>
                    @foreach ($colors as $color)
                    <tr>
                        <td>{{$color->id}}</td>
                        <td>{{$color->name}}</td>
                        <td>{{$color->code}}</td>
                        <td>{{$color->status == '1' ? 'Hidden' : 'Visible'}}</td>
                        <td>
                            <a href="{{url('admin/colors/'.$color->id.'/edit')}}" class="btn btn-sm btn-success">Edit</a>
                            {{-- <a href="{{url('admin/colors/'.$color->id.'/delete')}}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this color?')">Delete</a> --}}
                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-product-id="{{ $color->id }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                    @endforeach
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
                Are you sure you want to delete this color?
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
        const button = event.relatedTarget; // Button that triggered the modal
        const colorId = button.getAttribute('data-product-id'); // Extract product ID from data attribute
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin/colors/${colorId}/delete`; // Set the form action dynamically
    });
</script>



@endsection

