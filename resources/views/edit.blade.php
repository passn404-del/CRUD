@extends('base')

@section('content')
    
    <div class="card">
        <div class="card-header">
            <h2>Edit
                <a href="{{ url('/views') }}" class="btn btn-success float-end" title="Add">Back</a>
            </h2>
</div>
        <div class="card-body">
                <div class="card-body">
                    <form action="{{ url('/views/'.$Sample->id) }}" method="POST">
                        @csrf
                        @method('PATCH') 
                        
                    <input type="hidden" name="id" id="id" value={{ $Sample->id }} " id="id"></br> 
                    
                    <label>Name</label></br>
                    <input type="text" name="name" id="name" value="{{ $Sample->name }}" placeholder="{{ $Sample->name }}" class="form-control" ></br>    
                    
                    <label>Gender</label></br>
                    <input type="text" name="gender" id="gender" value="{{ $Sample->gender }}" placeholder="{{ $Sample->gender }}" class="form-control" ></br> 
                    
                    <label>Phone Number</label></br>
                    <input type="text" name="phoneNumber" id="phoneNumber" value="{{ $Sample->phoneNumber }}" placeholder="{{ $Sample->phoneNumber }}" class="form-control" ></br> 
                    
                    <label>Details</label></br>
                    <input type="text" name="detail" id="detail" value="{{ $Sample->detail }}" placeholder="{{ $Sample->detail }}" class="form-control" ></br> 

                    <input type="submit" value="Update" class="btn btn-success"></br>
                </form>
            </div>
        </div>   
    </div>

@stop