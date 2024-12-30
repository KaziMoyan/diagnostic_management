@extends('backend.layouts.master')
@section('title')
    Create New Account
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
                            <h4 class="card-title">Create New {{ $pageHeader['title'] }}</h4>
                            @include('backend.layouts.partials.message')
                            <form class="cmxform" method="post" action="{{ route($pageHeader['store_route']) }}">
                                @csrf
                                <fieldset>
                                    <div class="form-group">
                                        <x-default.label required="true" for="name">Name</x-default.label>
                                        <x-default.input name="name" class="form-control @error('name') is-invalid @enderror" id="name" type="text"></x-default.input>
                                        <x-default.input-error name="name"></x-default.input-error>
                                    </div>
                                    <div class="form-group">
                                        <label for="opening_balance">Opening Balance <strong
                                                class="text-danger">*</strong></label>
                                        <input id="opening_balance"
                                               class="form-control @error('opening_balance') is-invalid @enderror"
                                               name="opening_balance" type="number"
                                               value="{{ old('opening_balance') }}">
                                        @error('opening_balance')
                                        <strong class="text-danger">{{ $errors->first('opening_balance') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="account_number">Account Number <strong
                                                class="text-danger">*</strong></label>
                                        <input id="account_number"
                                               class="form-control @error('account_number') is-invalid @enderror"
                                               name="account_number" type="text" value="{{ old('account_number') }}">
                                        @error('account_number')
                                        <strong class="text-danger">{{ $errors->first('account_number') }}</strong>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <input id="description"
                                               class="form-control @error('description') is-invalid @enderror"
                                               name="description" type="text" value="{{ old('description') }}">
                                        @error('description')
                                        <strong class="text-danger">{{ $errors->first('description') }}</strong>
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
        <!-- content-wrapper ends -->
        @include('backend.layouts.partials.footer');
        <!-- partial -->
    </div>
@endsection

@push('scripts')

@endpush
