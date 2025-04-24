@extends('backend.layouts.master')
@section('title')
    Edit {{ $pageHeader['title'] }}
@endsection
@push('styles')

@endpush
@section('admin-content')
    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Modify  <strong>{{ $edited->name }}'s</strong> Information</h4>
                            @include('backend.layouts.partials.message')

                            <form class="cmxform" method="post" action="{{ route($pageHeader['update_route'], $edited->id) }}">
                                @method('PUT')
                                @csrf
                                <fieldset class="row">
                                    <div class="form-group col-md-6">
                                        <label for="name">Name <strong class="text-danger">*</strong></label>
                                        <input id="name" class="form-control "
                                               name="name" type="text" value="{{ old('name',$edited->name) }}">
                                        @error('name')
                                        <strong class="text-danger">{{ $errors->first('name') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <x-default.label required="true" for="type">Type</x-default.label>
                                        <select class="form-control" name="type" id="type">
                                            <option value="">--Choose--</option>
                                            @foreach(\App\Models\Reefer::$typeArray as $item)
                                                <option @selected(old('type', $edited->type) == $item) value="{{ $item }}">{{ $item }}</option>
                                            @endforeach
                                        </select>
                                        <x-default.input-error name="type"></x-default.input-error>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phone">Phone<strong
                                                class="text-danger">*</strong></label>
                                        <input id="phone"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               name="phone" type="number"
                                               value="{{ old('phone',$edited->phone) }}">
                                        @error('phone')
                                        <strong class="text-danger">{{ $errors->first('phone') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="designation">Description</label>
                                        <input id="designation"
                                               class="form-control"
                                               name="designation" type="text" value="{{ old('designation',$edited->designation) }}">
                                        @error('designation')
                                        <strong class="text-danger">{{ $errors->first('designation') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="office_time">Time</label>
                                        <input id="office_time"
                                               class="form-control"
                                               name="office_time"
                                               type="time"
                                               value="{{ old('office_time', $edited->office_time ?? '') }}">
                                        @error('office_time')
                                        <strong class="text-danger">{{ $message }}</strong>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="percent">Percent</label>
                                        <input id="percent"
                                               class="form-control"
                                               name="percent" type="number" value="{{ old('percent',$edited->percent) }}">
                                        @error('percent')
                                        <strong class="text-danger">{{ $errors->first('percent') }}</strong>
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
        <!-- content-wrapper ends -->

        <!-- partial -->
    </div>
@endsection

@push('scripts')

@endpush
