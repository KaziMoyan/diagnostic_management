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
            <h2>Purchase Details</h2>
            <a href="{{ route($pageHeader['index_route']) }}" class="btn btn-secondary mb-3">Back</a>

            <div class="card p-3">
                <h4>Supplier: {{ $purchase->supplier->name }}</h4>
                <p><strong>Purchase Date:</strong> {{ $purchase->purchase_date }}</p>
                <p><strong>Total Cost:</strong> ${{ number_format($purchase->total_cost, 2) }}</p>
                <p><strong>Paid Amount:</strong> ${{ number_format($purchase->paid_amount, 2) }}</p>
                <p><strong>Due Amount:</strong> ${{ number_format($purchase->due_amount, 2) }}</p>
            </div>

            <h3 class="mt-4">Purchased Items</h3>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Item Name</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Discount</th>
                    <th>Expiry Date</th>
                </tr>
                </thead>
                <tbody>
                @foreach($purchase->purchaseItems as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->item->name }}</td>
                        <td>{{ $item->supplier->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->unit_price, 2) }}</td>
                        <td>${{ number_format($item->discount_amount, 2) }}</td>
                        <td>{{ $item->expiry_date ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- main-panel ends -->
@endsection

@push('scripts')

@endpush
