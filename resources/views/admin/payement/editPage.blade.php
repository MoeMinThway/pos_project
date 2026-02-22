@extends('admin.layout.master')


@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">

            <h1 class="h3 mb-0 text-gray-800">
                 <a href="{{ route('admin#payment#paymentList') }}" class="btn btn-dark ">Insert</a>
                Payment Edit Page</h1>
            <form action="" method="get">

                <div class="input-group">
                    <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                        placeholder="Enter Search Key...">
                    <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="">
            <div class="row">
                <div class="col-4">
                    <div class="card">

                        <div class="card-body shadow">
                            <form action="{{ route('admin#payment#editPayment') }}" method="post" class="p-3 rounded">
                                @csrf
                                <input type="hidden" name="id" value="{{ $payment->id }}">
                                <div class="row my-2">
                                    <input type="text" name="accountName" value="{{ old('accountName',$payment->account_name) }}"
                                        class=" form-control  @error('accountName') is-invalid @enderror"
                                        placeholder="Name...">
                                    @error('accountName')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="row my-2">
                                    <input type="text" name="accountNumber" value="{{ old('accountNumber',$payment->account_number) }}"
                                        class=" form-control  @error('accountNumber') is-invalid @enderror"
                                        placeholder="Account Number...">
                                    @error('accountNumber')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="row my-2">
                                    <input type="text" name="type" value="{{ old('type',$payment->type) }}"
                                        class=" form-control  @error('type') is-invalid @enderror" placeholder="type...">
                                    @error('type')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>




                                <input type="submit" value="Create" class="btn btn-outline-primary mt-3">
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col ">

                    <table class="table table-hover shadow-sm ">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Account Number</th>
                                <th>Account Type</th>
                                <th>Created Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->id }}</td>
                                    <td>{{ $payment->account_name }}</td>
                                    <td>{{ $payment->account_number }}</td>
                                    <td>{{ $payment->type }}</td>
                                    <td>{{ $payment->created_at->format('j-F-Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin#payment#editPayementPage',$payment->id) }}" class="btn btn-sm btn-outline-secondary"> <i
                                                class="fa-solid fa-pen-to-square"></i> </a>
                                        <button type="button" onclick="confirmDelete({{ $payment->id }})" href=""
                                            class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach





                        </tbody>
                    </table>


                    <span class=" d-flex justify-content-end"> <span>{{ $payments->links() }} </span></span>

                </div>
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
                        location.href = "/admin/payment/deletePayement/" + $id
                    }, 1000)
                }
            });
        }
    </script>
@endsection
