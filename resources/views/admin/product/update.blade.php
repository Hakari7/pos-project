@extends('admin.layouts.master')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-8 offset-2 card p-3 shadow-sm rounded">

            <form action="{{route('product#update',$products->id)}}" method="post" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="oldPhoto" value="">
                <input type="hidden" name="oldImg" value="{{$products->image}}">

                <div class="card-body">
                    <div class="mb-3">
                        <img class="img-profile mb-1 w-50" id="output" src="{{asset('productImage/'.$products->image)}}">
                        <input type="file" name="image" class="form-control mt-1 @error('image')
                                is-invalid
                                @enderror" accept="image/*" onchange="loadFile(event)">
                        @error('image')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" value="{{old('name',$products->name)}}" class="form-control @error('name')
                                is-invalid
                                @enderror"
                                    placeholder="Enter Name...">
                                @error('name')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <select name="categoryId" id="" class="form-control ">
                                    <option value="">Choose Category...</option>
                                    @foreach ($categories as $items )
                                    <option value="{{$items->id}}"
                                        @if ($items->id == $products->category_id) selected @endif > {{$items->name}}
                                    </option>
                                    @endforeach

                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" value="{{old('price',$products->price)}}" class="form-control @error('price')
                                is-invalid
                                @enderror"
                                    placeholder="Enter Price...">
                                    @error('price')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" name="stock" value="{{old('stock',$products->stock)}}" class="form-control @error('stock')
                                is-invalid
                                @enderror"
                                    placeholder="Enter Stock...">
                                    @error('stock')
                                    <small class="text-danger">{{$message}}</small>
                                @enderror

                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="" cols="30" rows="10" class="form-control @error('description')
                                is-invalid
                                @enderror"
                            placeholder="Enter Description...">{{old('description',$products->description)}}</textarea>
                        @error('description')
                            <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Update Product" onclick=''
                            class=" btn btn-primary w-100 rounded shadow-sm">
                    </div>
                </div>
            </form>


        </div>

    </div>
</div>
@endsection