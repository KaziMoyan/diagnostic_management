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
                            <h4 class="card-title">{{ $pageHeader['title'] }}'s List</h4>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>DR</th>
                                        <th>Reefer By</th>
                                        <th>Total</th>
                                        <th>Due</th>
                                        <th>LAB</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($datas as $item)
                                        <tr id="table-data{{ $item->id }}">
                                            {{--                                            <td>{{ $loop->index + 1 }}</td>--}}
                                            <td>{{ $item->invoice_number }}</td>
                                            <td>{{ $item->patient_name ?? 'NA'}}</td>
                                            <td>{{ $item->reeferDr->name ?? 'NA' }}</td>
                                            <td>{{ $item->reeferBy->name ?? 'NA' }} ({{ $item->refer_fee_total }})</td>
                                            <td>{{ $item->total_amount }}</td>
                                            <td>{{ $item->due_amount }}</td>
                                            <td>
                                                <strong class="badge  {{ $item->isFullyProcessed() ? 'bg-success' : 'bg-warning' }}">{{ $item->isFullyProcessed() ? 'Complete' : 'Pending' }}</strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $item->status==\App\Models\Invoice::$deliveryStatusArray[0] ? 'danger' : 'success' }}">{{ $item->status }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route($pageHeader['edit_route'],$item->id) }}"
                                                   class="badge bg-info"><i class="fas fa-pen"></i></a>
                                                <a href="{{ route('admin.invoices.pdf-preview',$item->id) }}"
                                                   class="badge bg-danger"><i class="fas fa-file-pdf"></i></a>
                                                <a href="{{ route('admin.invoices.show',$item->id) }}"
                                                   class="badge bg-success"><i class="fas fa-eye"></i></a>
                                                <a class="badge bg-danger" href="javascript:void(0)"
                                                   onclick="dataDelete({{ $item->id }},'{{ $pageHeader['base_url'] }}')"><i
                                                            class="fas fa-trash"></i></a></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td>No record Found <a href="{{ route($pageHeader['create_route']) }}"
                                                                   class="badge btn-info">Create</a></td>
                                        </tr>
                                    @endforelse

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
