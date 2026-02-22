@extends('customer.layout.master')

@section('content')
    <div class="container " style="margin-top: 150px">
        <div class="row">
            <div class="card col-12 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <h5 class="mb-4">Payment methods</h5>


                            @foreach ($payments as $payment)
                                <div class="">
                                    <b>{{ $payment->type }}</b> ( Name : {{ $payment->account_name }})
                                </div>

                                Account : {{ $payment->account_number }}

                                <hr>
                            @endforeach

                        </div>
                        <div class="col">
                            <div class="card shadow-sm">
                                <div class="card-header">
                                    Payment Info
                                </div>
                                <div class="card-body">
                                    <div class="">
                                        <form action="{{ route('customer#order') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row mt-4">
                                                <div class="col">
                                                    <input type="text" name="name" id="" readonly
                                                        value="{{ Auth::user()->name == null ? Auth::user()->nickname : Auth::user()->name }}"
                                                        class="form-control " placeholder="User Name...">
                                                </div>
                                                <div class="col">
                                                    <input type="text" name="phone" id="" value="{{ old('phone') }}"
                                                        class="form-control " placeholder="09xxxxxxxx">
                                                        @error('phone')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                </div>

                                            </div>
                                            <div class="row mt-4">
                                                <div class="col">

                                                    <textarea name="address" rows="4" class="form-control" id="" placeholder="Address...">{{ old('address') }}</textarea>
                                                @error('address')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                </div>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col">
                                                    <select name="paymentType" id="" class=" form-select ">
                                                        <option value="">Choose Payment methods...</option>
                                                        @foreach ($payments as $payment)
                                                            <option value="{{ $payment->id }}" @if (old('paymentType') == $payment->id)
                                                                    selected
                                                            @endif>{{ $payment->type }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                        @error('paymentType')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                </div>
                                                <div class="col">
                                                    <input type="file" name="payslipImage" id="" value="{{ old('payslipImage') }}"
                                                        class="form-control ">
                                                          @error('payslipImage')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                </div>
                                                </div>
                                            </div>

                                            <div class="row mt-4">
                                                <div class="col">
                                                    <input type="hidden" name="orderCode" value="{{ $orderList[0]['order_code'] }}">
                                                    Order Code : <span
                                                        class="text-secondary fw-bold">{{ $orderList[0]['order_code'] }}</span>
                                                </div>
                                                <div class="col">
                                                    <input type="hidden" name="totalAmount" value="{{ $orderList[0]['finalTotal'] }}">
                                                    Total amt : <span class=" fw-bold">{{ $orderList[0]['finalTotal'] }}
                                                        mmk</span>
                                                </div>
                                            </div>

                                            <div class="row mt-4 mx-2">
                                                <button type="submit" class="btn btn-outline-success w-100"><i
                                                        class="fa-solid fa-cart-shopping me-3"></i> Order
                                                    Now...</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
