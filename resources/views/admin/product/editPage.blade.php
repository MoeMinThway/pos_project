@extends('admin.layout.master')

@section('content')
    <div class="container">
          <a href="{{ route('admin#product#list') }} " class="btn btn-dark text-white">Back</a>
        <div class="row">

            <div class="col-8 offset-2 card p-3 shadow-sm rounded">

                <form action="{{ route('admin#product#edit') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="mb-3">
                            <div class="text-center">
                                <img class="img-profile rounded mb-1 w-25" id="output"
                                    src="{{ asset('/productImage/' . $product->image) }}">
                            </div>
                            <input type="file" name="image" id="" accept="image/*"
                                class="form-control mt-1 @error('image') is-invalid

                                    @enderror "
                                onchange="loadFile(event)">

                        </div>

                        <div class="row">
                            <div class="col">
                                <input type="hidden" name="id" value="{{ old('id', $product->id) }}"
                                    class="form-control @error('id') is-invalid

                                    @enderror"
                                    placeholder="Enter Name...">
                                <input type="hidden" name="productImage" value="{{ old('productImage', $product->image) }}"
                                    class="form-control @error('image') is-invalid

                                    @enderror"
                                    placeholder="Enter Name...">

                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                        class="form-control @error('name') is-invalid

                                    @enderror"
                                        placeholder="Enter Name...">
                                    @error('name')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <select name="categoryId" id=""
                                        class="form-control @error('categoryId') is-invalid

                                    @enderror ">
                                        {{-- <option value="">Choose Category...</option> --}}

                                        {{-- @foreach ($categories as $c)
                                            <option value="{{ $c->id }}"
                                                @if ($c->id == $product->category_id) selected @endif>
                                                {{ $c->name }}</option>
                                        @endforeach --}}

                                        @foreach ($categories as $c)
                                            <option value="{{ $c->id }}"
                                                {{ $c->id == old('categoryId', $product->category_id) ? 'selected' : '' }}>
                                                {{ $c->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                    @error('categoryId')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="price" value="{{ old('price', $product->price) }}"
                                        class="form-control @error('price') is-invalid

                                    @enderror"
                                        placeholder="Enter Price...">
                                    @error('price')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3">
                                    <label class="form-label">Stock</label>
                                    <input type="text" name="stock" value="{{ old('stock', $product->stock) }}"
                                        class="form-control @error('stock') is-invalid

                                    @enderror"
                                        placeholder="Enter Stock...">
                                    @error('stock')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="" cols="30" rows="10"
                                class="form-control @error('description') is-invalid

                            @enderror "
                                placeholder="Enter Description...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <small class="invalid-feedback">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <input type="submit" value="Update Product" class=" btn btn-primary w-100 rounded shadow-sm">
                        </div>
                    </div>
                </form>


            </div>

        </div>
    </div>
@endsection
