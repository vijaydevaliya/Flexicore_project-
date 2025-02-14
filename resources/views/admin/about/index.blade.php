    @extends('layouts.admin')

    @section('content')

    <div class="row">
        <div class="col-md-12">
            @if (session('message'))
                <div class="alert alert-success">{{session('message')}}</div>
            @endif
            <div class="card">
                <div class="card-header">
                    <h3>Manage About Us Sections
                    <a href="{{ url('admin/about/createSection') }}" class="btn btn-primary btn-sm text-white float-end">
                        ADD Section
                    </a>
                    </h3>
                </div>
                <div class="card-body table-responsive">
                    <table id="Table" class="table table-borderd table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Style</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        </tbody>
                        @foreach($sections as $section)
                    <tr>
                        <td>{{ $section->title }}</td>
                        <td>{{ $section->style }}</td>
                        <td>
                            <a href="{{ url('admin/about/edit/'. $section->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ url('admin/about/destroy/'. $section->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endsection
