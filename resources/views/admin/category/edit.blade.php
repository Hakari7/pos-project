@extends('admin.layouts.master')

@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Category List</h1>
                    </div>

                    <div class="">
                        <div class="row">
                            <div class="col-4">
                                <div class="card">
                                    <div class="card-body shadow">
                                        <a href="{{route('category#list')}}"><button class="btn m-3 btn-outline-primary">Back</button></a>
                                        <form action="{{route('category#update',$category->id)}}" method="post" class="p-3 rounded">
                                            @csrf
                                            <input type="text" name="categoryName" value="{{old('categoryName',$category->name)}}"
                                                class=" form-control @error('categoryName') is-invalid @enderror "
                                                placeholder="Category Name...">

                                            <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                </div>
@endsection