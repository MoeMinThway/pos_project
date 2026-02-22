@extends('customer.layout.master')

@section('content')
    <div class="container py-5 mt-5">
        <div class="row justify-content-center mt-5">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4">
                        <h4 class="mb-0">Create Post</h4>
                    </div>

                    <div class="card-body p-4">

                        <form method="POST" action="{{ route('customer#contactCreate') }}">
                            @csrf
                            <!-- User ID -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">User Name</label>
                                <input disabled type="text" name="user_id" class="form-control form-control-lg"
                                    placeholder="Enter username"
                                    value="{{ Auth::user()->name != null ? Auth::user()->name : Auth::user()->nickname }}">

                            </div>

                            <!-- Title -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg"
                                    value="{{ old('title') }}" placeholder="Enter title">
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea name="message" rows="5" class="form-control" placeholder="Write your message...">{{ old('message') }}</textarea>
                                @error('message')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg rounded-3">
                                    Submit Post
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
