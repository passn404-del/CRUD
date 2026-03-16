@extends('base')
@section('content')

    <div class="container">
        <div class="card">
            <div class="col-12">
                <div class="card-home">
                    <div class="card-header">
                        <h2>Sample Crud
                            <div class="card-body, float-end">
                                <a href="{{ url('/views/create') }}" class="btn btn-success" title="Add">Add</a>
                            </div>
                        </h2>
                        <br>
                            <div class="table-home">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Name</th>
                                            <th>Gender</th>
                                            <th>Phone Number</th>
                                            <th>Detail's</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                <tbody>
                                        @foreach($sample as $crud)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $crud->name }}</td>
                                                <td>{{ $crud->gender }}</td>
                                                <td>{{ $crud->phoneNumber }}</td>
                                                <td>{{ $crud->detail }}</td>
                                                <td>
                                                    <a href="{{ url('/views/' . $crud->id) }}" title="View sample"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i></button></a>
                                                    <a href="{{ url('/views/' .$crud->id . '/edit') }}" title="Edit"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button></a>
                                                    <form method="POST" action="{{ url('/views' . '/' . $crud->id) }}" accept-charset="UTF-8" style="display:inline">
                                                        {{ method_field('DELETE') }}
                                                        {{ csrf_field() }}
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete sample"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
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
        </div>
    </div>
@endsection