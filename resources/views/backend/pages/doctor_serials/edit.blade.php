@extends('backend.layouts.master')

@section('title')
    Edit {{ $pageHeader['title'] }}
@endsection

@push('styles')

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endpush

@section('admin-content')

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Modify <strong>{{ $edited->patient_name }}'s</strong> Information</h4>
                            @include('backend.layouts.partials.message')

                            <form class="cmxform" method="post" action="{{ route($pageHeader['update_route'], $edited->id) }}">
                                @method('PUT')
                                @csrf
                                <fieldset>

                                    <div class="form-group">
                                        <x-default.label required="true" for="reefer_id">Doctor Name</x-default.label>

                                        <select class="form-control" name="reefer_id" id="reefer_id">
                                            <option value="">--Choose--</option>
                                            @foreach($reefers as $item)
                                                <option value="{{ $item->id }}" @if($edited->reefer_id == $item->id) selected @endif>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-default.input-error name="reefer_id"></x-default.input-error>
                                    </div>


                                    <div class="form-group">
                                        <x-default.label required="true" for="patient_name">Patient Name</x-default.label>
                                        <x-default.input name="patient_name" class="form-control" id="patient_name" type="text" value="{{ old('patient_name', $edited->patient_name) }}"></x-default.input>
                                        <x-default.input-error name="patient_name"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <x-default.label for="patient_phone">Patient Phone Number</x-default.label>
                                        <x-default.input name="patient_phone" class="form-control" id="patient_phone"
                                                         type="text" placeholder="Enter phone number" value="{{ old('patient_phone', $edited->patient_phone) }}"></x-default.input>
                                        <x-default.input-error name="patient_phone"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <x-default.label for="patient_age_year">Patient Age</x-default.label>
                                        <x-default.input name="patient_age_year" class="form-control" id="patient_age_year"
                                                         type="text" placeholder="Enter phone number" value="{{ old('patient_age_year', $edited->patient_age_year) }}"></x-default.input>
                                        <x-default.input-error name="patient_age_year"></x-default.input-error>
                                    </div>


                                    <div class="form-group">
                                        <x-default.label for="remarks">Remarks </x-default.label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="3">{{ old('remarks', $edited->remarks) }}</textarea>
                                        <x-default.input-error name="remarks"></x-default.input-error>
                                    </div>


                                    <div class="form-group">
                                        <label for="date">Date<strong class="text-danger">*</strong></label>
                                        <input id="date"
                                               class="form-control"
                                               name="date" type="date"
                                               value="{{ old('date', $edited->date) }}">
                                        @error('date')
                                        <strong class="text-danger">{{ $errors->first('date') }}</strong>
                                        @enderror
                                    </div>


                                    <x-default.button class="float-end mt-2 btn-success">Update</x-default.button>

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize select2 for searchable dropdown
            $('#reefer_id').select2({
                placeholder: "Select a Doctor",
                allowClear: true
            });
        });
    </script>
@endpush
