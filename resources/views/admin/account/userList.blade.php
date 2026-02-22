@extends('admin.layout.master')


@section('content')

                <div class="container">
                    <div class=" d-flex justify-content-between my-2">
                        <a href="{{ route('admin#account#adminList') }}"> <button class=" btn btn-sm btn-primary  "> Admin List</button> </a>
                        <div class="">
                            <form action="" method="get">

                                <div class="input-group">
                                    <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                                        placeholder="Enter Search Key...">
                                    <button type="submit" class=" btn bg-dark text-white"> <i
                                            class="fa-solid fa-magnifying-glass"></i> </button>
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

                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    <div>
                                        <img class=" rounded-circle w-50"
                                            src="{{ $user->profile == null ? asset('image/dImage.jpg') : asset('profile/' . $user->profile) }}">
                                    </div>
                                </td>
                                <td> {{ $user->name == null ? $user->nickname : $user->name }} </td>
                                <td>{{ $user->email }}</td>
                                <td>{!! $user->address != null ? $user->address : '<i class="fa-regular fa-circle-xmark text danger"></i>' !!}</td>
                                <td>{!! $user->phone != null ? $user->phone : '  <i class="fa-regular fa-circle-xmark text danger"></i>' !!}</td>


                                <td><span
                                        class="btn btn-sm bg-danger text-white rounded shadow-sm">{{ $user->role }}</span>
                                </td>

                                <td>{{ $user->created_at }}</td>
                                <td>
                                    @if ($user->provider == 'simple')
                                        <i class="fa-solid fa-right-to-bracket"></i>
                                    @endif
                                    @if ($user->provider == 'google')
                                        <i class="fa-brands fa-google"></i>
                                    @endif
                                    @if ($user->provider == 'github')
                                        <i class="fa-brands fa-github"></i>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->role != 'superAdmin')
                                        <button type="button" onclick="confirmDelete({{ $user->id }})"
                                            class="btn btn-outline-danger"> <i class="fa fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>

                <span class=" d-flex justify-content-end">{{ $users->links() }}</span>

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
