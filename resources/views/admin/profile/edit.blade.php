@extends('admin.layouts.master')
@section('content')
<div class="container-fluid">


    <!-- DataTales Example -->
    <div class="card shadow mb-4 col">
        <div class="card-header py-3">
            <div class="">
                <div class="">
                    <h6 class="m-0 font-weight-bold text-primary">Admin Profile ( <span
                            class="text-danger"> {{Auth::user()->role}}</span> ) </h6>
                </div>
            </div>
        </div>
        <form action="{{route('profile#updateProfile')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-3">

                        <img class="img-profile img-thumbnail" id="output" src="{{asset(Auth::user()->profile != null? 'profile/'.Auth::user()->profile : 'default/default-avatar-profile-icon-social-media-user-image-gray-avatar-icon-blank-profile-silhouette-vector-illustration_561158-3485.jpg')}}">


                        <input type="file" name="image" id="" class="form-control mt-1 " onchange="loadFile(event)">

                    </div>
                    <div class="col">

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label">
                                        Name</label>
                                    <input type="text" name="name" class="form-control @error('name')
                                        is-invalid
                                    @enderror"
                                        placeholder="Name..." value="{{Auth::user()->name != null ? Auth::user()->name : Auth::user()->nickname}}">
                                        @error('name')
                                            <small class="text-danger">{{$message}}</small>
                                        @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label @error('email')
                                        is-invalid
                                    @enderror">
                                        Email</label>
                                    <input type="text" name="email" class="form-control " value="{{Auth::user()->email}}"
                                        placeholder="Email...">
                                        @error('email')
                                        <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label @error('phone')
                                        is-invalid
                                    @enderror">
                                        Phone</label>
                                    <input type="text" name="phone" class="form-control " value="{{Auth::user()->phone}}"
                                        placeholder="09xxxxxx">
                                    @error('phone')
                                        <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label for="exampleFormControlInput1" class="form-label @error('address')
                                        is-invalid
                                    @enderror">
                                        Address</label>
                                    <input type="text" name="address" class="form-control " value="{{Auth::user()->address}}"
                                        placeholder="Address">
                                    @error('address')
                                        <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <input type="submit" id='sweet' value="Update" class="btn btn-primary mt-3">
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>
<!-- /.container-fluid -->
@endsection