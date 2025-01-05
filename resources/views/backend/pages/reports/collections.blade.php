@extends('backend.layouts.master')
@section('title')
    List of {{ $pageHeader['title'] }}'s
@endsection
@push('styles')

@endpush
@section('admin-content')
    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">

                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">{{ $pageHeader['title'] }}'s List</h4>
                            <form action="" method="GET" class="mb-4">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="start_date">Start Date:</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control"
                                               value="{{ request('start_date') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="end_date">End Date:</label>
                                        <input type="date" name="end_date" id="end_date" class="form-control"
                                               value="{{ request('end_date') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="status">Status:</label>
                                        <select class="form-control" name="status" id="">
                                            <option value="">Choose</option>
                                            @foreach(\App\Models\InvoiceList::$statusArray as $item)
                                                <option value="{{ $item }}">{{ $item }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="" class="btn btn-secondary ms-2">Reset</a>
                                    </div>
                                </div>
                            </form>
                            <p class="text-end"><span
                                    class="bg-info text-white p-1 ">Collection : <span>{{ $total_collection+$discount_amount }} </span></span>
                                | <span class="bg-danger text-white p-1 "> Due : <span>{{ $total_due }}</span></span>
                                | <span class="bg-danger text-white p-1 "> Refer Due : <span>{{ $refer_amount_total }}</span></span>
                            </p>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <div class="table-responsive">
                                <table class="table table-striped mt-3">
                                    <thead>
                                    <tr>
                                        <th>Id | Invoice</th>
                                        <th>Patient Name</th>
                                        <th>Total</th>
                                        <th>Due</th>
                                        <th>Discount</th>
                                        <th>Refer</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($datas as $item)
                                        <tr>

                                            <td>{{ $item->id ?? 'N/A' }} | {{ $item->invoice_number ?? 'N/A' }}</td>
                                            <td>{{ $item->patient_name ?? 'N/A' }}</td>
                                            <td>{{ $item->total_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->due_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->discount_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->refer_fee_total ?? 'N/A' }}</td>
                                            <td>

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-end">
                                    {!! $datas->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @include('backend.layouts.partials.footer');
    </div>
    <!-- main-panel ends -->
@endsection

@push('scripts')

@endpush
