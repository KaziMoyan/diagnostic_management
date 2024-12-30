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
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Modify  <strong>{{ $edited->name }}'s</strong> Information</h4>
                            @include('backend.layouts.partials.message')

                            <form class="cmxform" method="post" action="{{ route($pageHeader['update_route'], $edited->id) }}">
                                @method('PUT')
                                @csrf
                                <fieldset>
                                    <div class="form-group">
                                        <label for="name">Name <strong class="text-danger">*</strong></label>
                                        <input id="name" class="form-control @error('name') is-invalid @enderror"
                                               name="name" type="text" value="{{ old('name',$edited->name) }}">
                                        @error('name')
                                        <strong class="text-danger">{{ $errors->first('name') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="opening_balance">Opening Balance <strong
                                                class="text-danger">*</strong></label>
                                        <input id="opening_balance"
                                               class="form-control @error('opening_balance') is-invalid @enderror"
                                               name="opening_balance" type="number"
                                               value="{{ old('opening_balance',$edited->opening_balance) }}">
                                        @error('opening_balance')
                                        <strong class="text-danger">{{ $errors->first('opening_balance') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="account_number">Account Number <strong
                                                class="text-danger">*</strong></label>
                                        <input id="account_number"
                                               class="form-control @error('account_number') is-invalid @enderror"
                                               name="account_number" type="text" value="{{ old('account_number',$edited->account_number) }}">
                                        @error('account_number')
                                        <strong class="text-danger">{{ $errors->first('account_number') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <input id="description"
                                               class="form-control @error('description') is-invalid @enderror"
                                               name="description" type="text" value="{{ old('description',$edited->description) }}">
                                        @error('description')
                                        <strong class="text-danger">{{ $errors->first('description') }}</strong>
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
        @include('backend.layouts.partials.footer');
        <!-- partial -->
    </div>
@endsection

@push('scripts')

@endpush
