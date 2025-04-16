@extends('backend.layouts.master')

@section('title')
    All {{ $pageHeader['title'] }}
@endsection

@section('admin-content')
<!-- partial -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12">

                <div class="d-flex justify-content-between mb-3">
                    <h4 class="card-title">{{ $pageHeader['title'] }} List</h4>
                    <a href="{{ route($pageHeader['create_route']) }}" class="btn btn-success">+ Add New Prescription</a>
                </div>

                @include('backend.layouts.partials.message')

                <div class="card">
                    <div class="card-body">
                        @if($prescriptions->count())
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Doctor Name</th>
                                            <th>Investigation</th>
                                            <th>Diagnosis</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($prescriptions as $key => $prescription)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $prescription->doctor?->name ?? 'N/A' }}</td>
                                                <td>{{ $prescription->investigation }}</td>
                                                <td>{{ $prescription->diagnosis }}</td>
                                                <td>
                                                    <span class="badge bg-success">{{ ucfirst($prescription->status) }}</span>
                                                </td>
                                                <td>{{ $prescription->created_at->format('d M Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.prescriptions.show', $prescription->id) }}" class="btn btn-info btn-sm">View</a>
                                                    <a href="{{ route('admin.prescriptions.edit', $prescription->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                   
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No prescriptions found.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
