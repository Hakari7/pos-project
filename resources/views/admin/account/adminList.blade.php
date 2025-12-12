    @extends('admin.layouts.master')

    @section('content')
    <div class="container">
        <div class=" d-flex justify-content-between my-2">
            <a href=""> <button class=" btn btn-sm btn-secondary  "> User List</button> </a>
            <div class="">
                <form action="{{route('account#adminList')}}" method="get">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{request('searchKey')}}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i
                                class="fa-solid fa-magnifying-glass"></i> </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-hover shadow-sm ">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th> Platform</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($admin as $item)
                        <tr>
                            <td>
                                <img width="80px" src="{{asset($item->profile != null ? 'profile/'.$item->profile : 'default/default-avatar-profile-icon-social-media-user-image-gray-avatar-icon-blank-profile-silhouette-vector-illustration_561158-3485.jpg')}}" alt="">
                            </td>
                            <td>{{$item->name != null? $item->name : $item->nickname}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->address}}</td>
                            <td>{{$item->phone}}</td>
                            <td><span class="btn btn-sm bg-danger text-white rounded shadow-sm">{{$item->role}}</span></td>
                            <td>{{$item->created_at->format('j-F-Y')}}</td>
                            <td>{{$item->provider}}</td>

                            <td>
                                @if ($item->role != 'superadmin')
                                <button onclick="deleteprocess({{$item->id}})" class="text-danger btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            @endif
                            </td>

                        </tr>
                        @endforeach


                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{$admin->links()}}</span>

            </div>
        </div>
    </div>
    @endsection

    @section('sweet')
        <script>
            function deleteprocess($id){
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                        });

                        setTimeout(() => {
                            location.href = "/admin/account/admin/deleteList/" + $id;
                        }, 1000);

                    }
                    });
            }
        </script>
@endsection