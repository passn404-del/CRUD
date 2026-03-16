@extends('base')

    @section('content') 

        <div class="card">
            <div class="card-header">
                <h2>Add New
                    <a href="{{ url('/views') }}" class="btn btn-success float-end" title="Add">Back</a>
                </h2>

                <div class="card-body">
                    <form action="{{ url('views') }}" method="post">
                        {!! csrf_field () !!}

                        <div class="input-group">
                            <input type="text" required name="name" id="name">
                            <label>Full Name</label>
                        </div>
                        <br>
                        <div class="input-group">
                            <input type="text" required name="gender" id="gender">
                            <label>Gender</label>
                        </div>
                        <br>
                        <div class="input-group">
                            <input type="text" required name="phoneNumber" id="phoneNumber">
                            <label>Phone Number</label>
                        </div>
                        <br>
                        <div class="input-group">
                            <input type="text" required name="detail" id="detail">
                            <label>Detail's</label>
                        </div>
                        <br>
                        <input type="submit" value="Save" class="btn btn-success">
                    </form>
                </div>
            </div>
        </div>

@stop