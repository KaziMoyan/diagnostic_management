@extends('backend.layouts.master')

@section('title')
    Create New {{ $pageHeader['title'] }}
@endsection

@push('styles')
    <!-- Add Select2 CSS for better dropdown UI -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endpush


@section('admin-content')
    
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Create New {{ $pageHeader['title'] }}</h4>
                            @include('backend.layouts.partials.message')
                            <form class="cmxform" method="post" action="{{ route($pageHeader['store_route']) }}">
                                @csrf
                                <fieldset>
                                    <div class="form-group">
                                        <x-default.label required="true" for="reefer_id">Doctor Name</x-default.label>
                                        
                                        <select class="form-control" name="reefer_id" id="reefer_id">
                                            <option value="">--Choose--</option>
                                            @foreach($reefers as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-default.input-error name="reefer_id"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <x-default.label required="true" for="patient_name">Patient Name</x-default.label>
                                        <x-default.input name="patient_name" class="form-control" id="patient_name"
                                                         type="text"></x-default.input>
                                        <x-default.input-error name="patient_name"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <x-default.label for="patient_phone">Patient Phone Number</x-default.label>
                                        <x-default.input name="patient_phone" class="form-control" id="patient_phone"
                                                         type="text" placeholder="Enter phone number"></x-default.input>
                                        <x-default.input-error name="patient_phone"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <x-default.label for="remarks">Remarks </x-default.label>
                                        <textarea class="form-control" name="remarks" id="remarks" rows="3" placeholder=""></textarea>
                                        <x-default.input-error name="remarks"></x-default.input-error>
                                    </div>

                                    <div class="form-group">
                                        <label for="date">Date<strong class="text-danger">*</strong></label>
                                        <input id="date"
                                               class="form-control"
                                               name="date" type="date"
                                               value="{{ old('date') }}">
                                        @error('date')
                                        <strong class="text-danger">{{ $errors->first('date') }}</strong>
                                        @enderror
                                    </div>

                                    <x-default.button class="float-end mt-2 btn-success">Create</x-default.button>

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
           
            $('#reefer_id').select2({
                placeholder: "Select a Doctor",
                allowClear: true
            });
        });
    </script>
@endpush
