@extends('admin.layout.master')


@section('content')
    <div class="container">
        <div class=" d-flex justify-content-between my-2">
            <a href="{{ route('admin#account#userList') }}"> <button class=" btn btn-sm btn-secondary  "> User List</button>
            </a>
            <div class="">
                <form action="" method="get">

                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <table class="table table-hover shadow-sm text-center ">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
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

                        @foreach ($admins as $admin)
                            <tr>
                                <td>{{ $admin->id }}</td>
                                <td>
                                    <div>
                                        <img class=" rounded-circle w-50"
                                            src="{{ $admin->profile == null ? asset('image/dImage.jpg') : asset('profile/' . $admin->profile) }}">
                                    </div>
                                </td>
                                <td> {{ $admin->name == null ? $admin->nickname : $admin->name }} </td>
                                <td>{{ $admin->email }}</td>
                                <td>{!! $admin->address != null ? $admin->address : '<i class="fa-regular fa-circle-xmark text danger"></i>' !!}</td>
                                <td>{!! $admin->phone != null ? $admin->phone : '  <i class="fa-regular fa-circle-xmark text danger"></i>' !!}</td>


                                <td><span
                                        class="btn btn-sm bg-danger text-white rounded shadow-sm">{{ $admin->role }}</span>
                                </td>

                                <td>{{ $admin->created_at }}</td>
                                <td>
                                    @if ($admin->provider == 'simple')
                                        <i class="fa-solid fa-right-to-bracket"></i>
                                    @endif
                                    @if ($admin->provider == 'google')
                                        <i class="fa-brands fa-google"></i>
                                    @endif
                                    @if ($admin->provider == 'github')
                                        <i class="fa-brands fa-github"></i>
                                    @endif
                                </td>
                                <td>
                                    @if ($admin->role != 'superAdmin')
                                        <button type="button" onclick="confirmDelete({{ $admin->id }})"
                                            class="btn btn-outline-danger"> <i class="fa fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{ $admins->links() }}</span>

            </div>
        </div>
    </div>
@endsection



@section('js-script')
    <script>
        function confirmDelete($id) {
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
                    console.log($id);
                    setInterval(() => {
                        location.href = "/admin/account/admin/delete/" + $id
                    }, 1000)
                }
            });
        }
    </script>
@endsection
