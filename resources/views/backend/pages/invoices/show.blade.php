@extends('backend.layouts.master')
@section('title')
    List of Account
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
                            <h4 class="card-title">{{ $pageHeader['title'] }}'s Details</h4>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Details</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th>Invoice:</th>
                                        <td>{{ $singleData->invoice_number }}</td>
                                    </tr>
                                    <tr>
                                        <th>Patient Name:</th>
                                        <td>{{ $singleData->patient_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Patient Phone:</th>
                                        <td>{{ $singleData->patient_phone }}</td>
                                    </tr>
                                    </tbody>
                                </table>

                                <table class="table table-striped mt-3">
                                    <thead>
                                    <tr>
                                        <th>Test Name</th>
                                        <th>price</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($singleData->invoiceList as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->price }}</td>
                                            <td>
                                                <span class="badge
                                                 @if($item->status==\App\Models\InvoiceList::$statusArray[0])
                                                 bg-danger
                                                 @elseif($item->status==\App\Models\InvoiceList::$statusArray[1])
                                                bg-warning
                                                 @elseif($item->status==\App\Models\InvoiceList::$statusArray[2])
                                                 bg-info
                                                 @else
                                                 bg-dark
                                                @endif
                                                ">
                                                    {{ $item->status }}

                                                </span>
                                                @if($item->status==\App\Models\InvoiceList::$statusArray[2])
                                                    <a class="badge bg-danger" href="{{ route('admin.lab.report.pdf-preview',$item->id) }}"><i class="fas fa-file-pdf"></i></a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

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
