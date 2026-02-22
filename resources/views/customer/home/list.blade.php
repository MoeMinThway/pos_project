@extends('customer.layout.master')


@section('content')
    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5 mt-5">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4">
                    <div class="col-lg-4 text-start">
                        {{-- <h1>Our Organic Products</h1> --}}
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            <li class="nav-item">
                                <a class="d-flex m-2 py-2 bg-light rounded-pill @if (!request('categoryId')) active @endif"
                                    href="{{ url('customer/home') }}">
                                    <span class="text-dark" style="width: 130px;">All Products</span>
                                </a>
                            </li>
                            @foreach ($categories as $category)
                                <li class="nav-item">
                                    <a class="d-flex m-2 py-2 bg-light rounded-pill @if ($category->id == request('categoryId')) active @endif"
                                        href="{{ url('customer/home?categoryId=' . $category->id) }}">
                                        <span class="text-dark" style="width: 130px;">{{ $category->name }} </span>
                                    </a>
                                </li>
                            @endforeach


                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div id="tab-1" class="tab-pane fade show p-0 active">
                        <div class="row g-4">
                            <div class="col-3">
                                <div class="form">
                                    <form action="{{ route('customer#home') }}" method="get">

                                        <div class="input-group">
                                            <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                                                class=" form-control" placeholder="Enter Search Key...">
                                            <button type="submit" class=" btn"> <i
                                                    class="fa-solid fa-magnifying-glass"></i> </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <form action="{{ route('customer#home') }}" method="get">

                                            <input type="text" name="minPrice" value="{{ request('minPrice') }}"
                                                placeholder="Minimum Price..." class=" form-control my-2">
                                            <input type="text" name="maxPrice" value="{{ request('maxPrice') }}"
                                                placeholder="Maximun Price..." class=" form-control my-2">
                                            <input type="submit" value="Search" class=" btn btn-success my-2 w-100">
                                        </form>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <form action="" method="get">
                                            @csrf
                                            <select name="sortingType" class="form-control w-100 bg-white mt-3">
                                                <option @if (request('sortingType') == 'name,asc') selected @endif value="name,asc">
                                                    Name: A - Z</option>
                                                <option @if (request('sortingType') == 'name,desc') selected @endif value="name,desc">
                                                    Name: Z - A</option>
                                                <option @if (request('sortingType') == 'price,asc') selected @endif value="price,asc">
                                                    Price : Low - High</option>
                                                <option @if (request('sortingType') == 'price,desc') selected @endif
                                                    value="price,desc">Price : High - Low</option>
                                                <option @if (request('sortingType') == 'created_at,asc') selected @endif
                                                    value="created_at,asc">Date : Desc to Asc</option>
                                                <option @if (request('sortingType') == 'created_at,desc') selected @endif
                                                    value="created_at,desc">Date : Asc to Desc</option>
                                            </select>

                                            <input type="submit" value="Sort" class=" btn btn-success my-3 w-100">
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <form action="{{ route('customer#home') }}" method="get">



                                            <input type="submit" value="Clear Filter" class=" btn btn-danger my-3 w-100">
                                        </form>
                                    </div>
                                </div>

                            </div>
                            <div class="col-9">
                                <div class="row g-4">


                                    @if (count($products) != 0)
                                        @foreach ($products as $product)
                                            <div class="col-4">

                                                <div class="rounded position-relative fruite-item">
                                                    <div class="fruite-img">
                                                        <a href="{{ route('customer#product#details', $product->id) }}"><img
                                                                src="{{ asset('productImage/' . $product->image) }}"
                                                                style="height: 250px" class="img-fluid w-100 rounded-top"
                                                                alt=""></a>
                                                    </div>
                                                    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                                        style="top: 10px; left: 10px;">{{ $product->category_name }} </div>
                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <h4>{{ $product->name }}</h4>
                                                        <p>{{ Str::words($product->description, 10, '...') }}</p>
                                                        <div class="d-flex justify-content-between flex-lg-wrap">
                                                            <p class="text-dark fs-5 fw-bold mb-0">{{ $product->price }}
                                                                mmk
                                                            </p>
                                                            {{-- "userId" => "4"
                                                            "productId" => "1"
                                                            "qty" => "1" --}}
                                                            {{-- <a href="{{ route('customer#creatCart') }}"
                                                                class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                                                    class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                                                                cart</a> --}}
                                                            <form action="{{ route('customer#creatCart') }}" method="post">
                                                                @csrf
                                                                <input type="hidden" name="userId"
                                                                    value="{{ Auth::user()->id }}">
                                                                <input type="hidden" name="productId"
                                                                    value="{{ $product->id }}">
                                                                <input type="hidden" name="qty" value="1">
                                                                <button type="submit"
                                                                    class="btn border border-secondary rounded-pill px-3 text-primary"><i
                                                                        class="fa fa-shopping-bag me-2 text-primary"></i>
                                                                    Add to
                                                                    cart</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center">
                                            <span class="text-muted my-2 h3D">There is no product</span>
                                        </div>
                                    @endif

                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Fruits Shop End-->
@endsection
