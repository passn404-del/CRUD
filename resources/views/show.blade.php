@extends('base')

@section('content')
    
    <div class="card">
        <div class="card-header">
            <h3>Show
                <a href="{{ url('/views') }}" class="btn btn-success float-end" title="Add">Back</a>
            </h3>
        </div>
                <div class="card-body">
                    <label><h6>Name</h6></label>
                    </br>
                    <input class="form-control" type="text" placeholder={{ $Sample->name }} disabled>
                    </br>    
                    
                    <label><h6>Gender</h6></label>
                    </br>
                    <input class="form-control" type="text" placeholder={{ $Sample->gender }} disabled>
                    </br>
                    
                    <label><h6>Phone Number</h6></label>
                    </br>
                    <input class="form-control" type="text" placeholder={{ $Sample->phoneNumber }} disabled>
                    </br>
                    
                    <label><h6>Details</h6></label>
                    </br>
                    <input class="form-control" type="text" placeholder={{ $Sample->detail }} disabled>
                    </br> 
                </div>
    </div>
    
@endsection