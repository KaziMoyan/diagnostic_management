@extends('backend.layouts.master')

@section('title')
    View {{ $pageHeader['title'] }}
@endsection

@section('admin-content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Prescription Details</h3>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Doctor:</strong>
                <p>{{ $prescription->doctor->name ?? 'N/A' }}</p>
            </div>

            <div class="mb-3">
                <strong>Diagnosis:</strong>
                <p>{{ $prescription->diagnosis ?? 'N/A' }}</p>
            </div>

            <div class="mb-3">
                <strong>Investigation:</strong>
                <p>{{ $prescription->investigation ?? 'N/A' }}</p>
            </div>

            <div class="mb-3">
                <strong>Created At:</strong>
                <p>{{ $prescription->created_at->format('d M Y') }}</p>
            </div>

            <hr>

            <h4 class="mb-3">Prescribed Drugs</h4>
            @forelse($prescription->drugs as $drug)
                <div class="card mb-3 p-3 border">
                    <p><strong>Name:</strong> {{ $drug->name }}</p>
                    <p><strong>Rule:</strong> {{ $drug->rule }}</p>
                    <p><strong>Time:</strong> {{ $drug->time }}</p>
                    <p><strong>Note:</strong> {{ $drug->note }}</p>
                    <p><strong>Duration:</strong> {{ $drug->duration }}</p>
                </div>
            @empty
                <p>No drugs found for this prescription.</p>
            @endforelse

            <div class="mt-4">
                <a href="{{ route($pageHeader['index_route']) }}" class="btn btn-secondary">← Back to All Prescriptions</a>
            </div>
        </div>
    </div>
</div>
@endsection
