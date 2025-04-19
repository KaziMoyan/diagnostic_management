@extends('backend.layouts.master')

@section('title')
    Create New {{ $pageHeader['title'] }}
@endsection

@push('styles')
<style>
    .drug-item { margin-bottom: 10px; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
</style>
@endpush

@section('admin-content')
<!-- partial -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Create New {{ $pageHeader['title'] }}</h4>
                        @include('backend.layouts.partials.message')

                        <form method="post" action="{{ route($pageHeader['store_route']) }}">
                            @csrf
                            <fieldset>
<<<<<<< HEAD
                               
                                <x-default.label required="true" for="doctor_id">Doctor Name</x-default.label>
                                <select class="form-control" name="reefer_id" id="reefer_id" required>
=======

<div class="form-group">
    <x-default.label required="true" for="reefer_id">Doctor Name</x-default.label>
    <select class="form-control" name="reefer_id" id="reefer_id" required>
        <option value="">--Choose--</option>
        @foreach($reefers as $item)
            <option value="{{ $item->id }}">{{ $item->name }}</option>
        @endforeach
    </select>
    <x-default.input-error name="reefer_id"></x-default.input-error>
</div>
>>>>>>> 77779d9c4f4c6786846a7d89cd6c9d266d35703d

                                    <option value="">--Choose--</option>
                                    @foreach($reefers as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                <x-default.input-error name="doctor_id"></x-default.input-error>
                                



                                <div class="form-group">
                                    <x-default.label for="investigation">Investigation</x-default.label>
                                    <textarea name="investigation" class="form-control" id="investigation" rows="2"></textarea>
                                </div>
                                <div class="form-group">
                                    <x-default.label for="diagnosis">Diagnosis</x-default.label>
                                    <textarea name="diagnosis" class="form-control" id="diagnosis" rows="2"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Drugs</label>
                                    <div id="drugContainer"></div>
                                    <button type="button" class="btn btn-primary mt-2" id="addDrug">+ Add Drug</button>
                                </div>


                                <x-default.button class="float-end mt-4 btn-success">Create Prescription</x-default.button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#addDrug').click(function () {
        $('#drugContainer').append(`
            <div class="drug-item row align-items-end">
                <div class="col-md-3">
                    <label>Drug Name</label>
                    <input type="text" name="drug_name[]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label>Rule</label>
                    <input type="text" name="drug_rule[]" class="form-control">
                </div>
                <div class="col-md-2">
                    <label>Time</label>
                    <input type="text" name="drug_time[]" class="form-control">
                </div>
                <div class="col-md-3">
                    <label>Note</label>
                    <input type="text" name="drug_note[]" class="form-control">
                </div>
                 <div class="col-md-3">
                    <label>Duration</label>
                    <input type="text" name="drug_duration[]" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removeDrug mt-4">Remove</button>
                </div>
            </div>
        `);
    });

    $(document).on('click', '.removeDrug', function () {
        $(this).closest('.drug-item').remove();
    });
</script>
@endpush
