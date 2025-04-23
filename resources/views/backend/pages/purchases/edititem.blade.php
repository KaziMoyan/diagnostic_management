@extends('backend.layouts.master')

@section('title')
    Edit {{ $pageHeader['title'] }} Item
@endsection

@push('styles')
    <!-- Add any custom styles if needed -->
@endpush

@section('admin-content')

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit {{ $pageHeader['title'] }} Item</h4>
                        @include('backend.layouts.partials.message')
                        <form method="post" action="{{ route($pageHeader['update_route'], $item->id) }}">
                            @csrf
                            @method('PUT')
                            <fieldset>
                                <h4 class="bg-info">Step 1</h4>
                                <div id="step1-items">
                                    @foreach($purchase->items as $item)
                                        @php $pivot = optional($item->pivot); @endphp

                                        <div class="form-row align-items-end item-row">
                                            <div class="form-group col-md-4">
                                                <label>Item</label>
                                                <select name="item_id[]" class="form-control item">
                                                    <option value="">--Choose--</option>
                                                    @foreach($items as $availableItem)
                                                        <option value="{{ $availableItem->id }}" {{ $availableItem->id == $item->id ? 'selected' : '' }}>
                                                            {{ $availableItem->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Quantity</label>
                                                <input type="number" name="quantity[]" class="form-control quantity" value="{{ $pivot->quantity }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Unit Price</label>
                                                <input type="number" name="unit_price[]" class="form-control unit_price" value="{{ $pivot->unit_price }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Discount Amount</label>
                                                <input type="number" name="discount_amount[]" class="form-control discount_amount" value="{{ $pivot->discount_amount }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label>Expiry Date</label>
                                                <input type="date" name="expiry_date[]" class="form-control expiry_date" value="{{ $pivot->expiry_date }}">
                                            </div>

                                            <div class="form-group col-md-4">
                                                <button type="button" class="btn btn-danger remove-item mt-4">Remove</button>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($purchase->items->isEmpty())
                                        <p class="text-muted">No items found for this purchase.</p>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-primary mt-2" id="add-item">+ Add Another</button>

                                <h4 class="bg-info mt-4">Step 2</h4>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label>Supplier</label>
                                        <select name="supplier_id" id="supplier_id" class="form-control">
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ $supplier->id == $purchase->supplier_id ? 'selected' : '' }}>
                                                    {{ $supplier->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Purchase Date</label>
                                        <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ $purchase->purchase_date }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Total Cost</label>
                                        <input type="number" name="total_cost" id="total_cost" class="form-control" value="{{ $purchase->total_cost }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Paid Amount</label>
                                        <input type="number" name="paid_amount" id="paid_amount" class="form-control" value="{{ $purchase->paid_amount }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Due Amount</label>
                                        <input type="number" name="due_amount" id="due_amount" class="form-control" value="{{ $purchase->due_amount }}" readonly>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success float-end mt-2">Update</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        
        $("#add-item").click(function () {
            let newRow = $(".item-row:first").clone();
            newRow.find("input, select").val("");
            $("#step1-items").append(newRow);
        });

      
        $(document).on("click", ".remove-item", function () {
            if ($(".item-row").length > 1) {
                $(this).closest(".item-row").remove();
            }
        });

       
        $("#paid_amount, #total_cost").on("input", function () {
            let total = parseFloat($("#total_cost").val()) || 0;
            let paid = parseFloat($("#paid_amount").val()) || 0;
            let due = total - paid;
            $("#due_amount").val(due);
        });
    });
</script>
@endpush
