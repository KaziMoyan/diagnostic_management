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
                                        <label for="end_date">Export (PDF)</label>
                                        <select class="form-control" name="export" id="">
                                            <option value="">No</option>
                                            <option value="pdf">PDF</option>
{{--                                            <option value="csv">CSV</option>--}}
                                        </select>
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="" class="btn btn-secondary ms-2">Reset</a>
                                    </div>
                                </div>
                            </form>
                            <p class="text-end"><span
                                    class="bg-info text-white p-1 ">Collection : <span>{{ $total_collection-$total_due }} </span></span>
                                | <span class="bg-danger text-white p-1 "> Due : <span>{{ $total_due }}</span></span>
                                | <span class="bg-danger text-white p-1 "> Refer Due : <span>{{ $refer_amount_total- $refer_amount_paid }}</span></span>
                            </p>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <div class="table-responsive">
                                <table class="table table-striped mt-3">
                                    <thead>
                                    <tr>
                                        <th>Id|INV</th>
                                        <th>Patient Name</th>
                                        <th>Age</th>
                                        <th>Test Names</th>
                                        <th>Sub Total</th>
                                        <th>Discount</th>
                                        <th>Due</th>
                                        <th>Collection</th>
                                        <th>Refer Amount</th>
                                        <th>Doctor</th>
                                        <th>Refer</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($datas as $date => $items)
                                        <tr>
                                            <td colspan="12" class="text-left bg-gray-200 font-bold"><strong> Date: {{ $date }} </strong></td>
                                        </tr>
                                    @foreach($items as $item)
                                        <tr>

                                            <td>{{ $item->id ?? 'N/A' }}|{{ $item->invoice_number ?? 'N/A' }}</td>
                                            <td>{{ $item->patient_name ?? 'N/A' }}</td>
                                            <td>{{ $item->patient_age_year ?? 'N/A' }}</td>
                                            <td>  @foreach($item->invoiceList as $invoice)
                                                    {{ $invoice->product->name ?? 'No Product' }},
                                                    @endforeach
                                            </td>
                                            <td>{{ $item->total_amount + $item->discount_amount }}</td>
                                            <td>{{ $item->discount_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->due_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->total_amount-$item->due_amount ?? 'N/A' }}</td>
                                            <td>{{ $item->refer_fee_total - ($item->costs->sum('amount')) }}</td>
                                            <td>{{ $item->reeferDr->name ?? 'N/A' }}</td>
                                            <td>{{ $item->reeferBy->name ?? 'N/A' }}</td>
                                            <td>

                                            </td>
                                        </tr>
                                    @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-end">
                                    {!! $datas->appends(request()->query())->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <!-- main-panel ends -->
@endsection

@push('scripts')

@endpush
