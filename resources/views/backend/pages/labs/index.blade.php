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
                                        <label for="start_date">Status:</label>
                                        <select class="form-control" name="status" id="">
                                            <option value="">Choose</option>
                                            @foreach(\App\Models\InvoiceList::$statusArray as $item)
                                            <option @selected($item == request('status')) value="{{ $item }}">{{ $item }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="{{ route('admin.costs.index') }}" class="btn btn-secondary ms-2">Reset</a>
                                    </div>
                                </div>
                            </form>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <div class="table-responsive">
                                <table class="table table-striped mt-3">
                                    <thead>
                                    <tr>
                                        <th>Test Name</th>
                                        <th>Id | Invoice</th>
                                        <th>Patient Name</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($datas as $item)
                                        <tr>
                                            <td>{{ $item->product->name }}</td>
                                            <td>{{ $item->invoice->id }} | {{ $item->invoice->invoice_number }}</td>
                                            <td>{{ $item->invoice->patient_name }}</td>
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
                                                <div class="row">
                                                    <div class="col-md-2">

                                                @if($item->status==\App\Models\InvoiceList::$statusArray[0] || $item->status==\App\Models\InvoiceList::$statusArray[1])
                                                    <div class="form-check form-switch">
                                                        <input onclick="activeData({{ $item->id }},'/admin/labs')"
                                                               {{ $item->status==\App\Models\InvoiceList::$statusArray[1] ? 'checked' : '' }}
                                                               class="form-check-input" name="" type="checkbox"
                                                               id="status_switch{{ $item->id }}">
                                                    </div>
                                                @endif
                                                    </div>
                                                    <div class="col-md-2">
                                                @if($item->status==\App\Models\InvoiceList::$statusArray[1])
                                                    <a class="badge bg-info"
                                                       href="{{ route('admin.labs.edit',$item->id) }}"><i
                                                                class="fas fa-pencil"></i></a>
                                                @endif
                                                    </div>
                                                </div>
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
