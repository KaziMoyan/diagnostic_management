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
            <div class="row">

                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">{{ $pageHeader['title'] }}'s List</h4>
                            <p class="card-description">
                                @include('backend.layouts.partials.message')
                            </p>
                            <form method="get">
                                <div class="form-group">
                                    <x-default.label  required="true" for="month">Month</x-default.label>
                                    <select  class="form-control" name="month" id="">
                                        <option value="">Choose Month</option>
                                        <option value="january">January</option>
                                        <option value="">January</option>
                                        <option value="">January</option>
                                        <option value="">January</option>
                                        <option value="">January</option>
                                        <option value="">January</option>
                                        <option value="">January</option>

                                        
                                    </select>
                                    <x-default.input-error name="month"></x-default.input-error>
                                </div>


                                <div class="form-group">
                                    <x-default.label  required="true" for="type">Type</x-default.label>
                                    <select  class="form-control" name="type" id="">
                                        <option value="Loan">Loan</option>
                                        <option value="Deposit">Deposit</option>
                                        <option value="Advance From Shareholder">Advance From Shareholder</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <x-default.input-error name="type"></x-default.input-error>
                                </div>
                                <button type="submit">Search</button>

                            </form>
                            <div class="table-responsive">

                                <table class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>type</th>
                                        <th>amount</th>
                                        <th>note</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($datas as $item)
                                        <tr id="table-data{{ $item->id }}">
                                            <td>{{ $loop->index + 1 }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->type }}</td>
                                            <td>{{ $item->amount }}</td>
                                            <td>{{ $item->note }}</td>

                                            <td>
                                                <a href="{{ route($pageHeader['edit_route'],$item->id) }}"
                                                   class="badge bg-info"><i class="fas fa-pen"></i></a>
                                                <a class="badge bg-danger" href="javascript:void(0)"
                                                   onclick="dataDelete({{ $item->id }},'{{ $pageHeader['base_url'] }}')"><i
                                                        class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td>No record Found <a href="{{ route($pageHeader['create_route']) }}"
                                                                   class="btn btn-info">Create</a></td>
                                        </tr>
                                    @endforelse

                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-end">
                                    {!! $datas->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- main-panel ends -->
@endsection

@push('scripts')
<script>
    function dataDelete(id, baseUrl) {
        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: baseUrl + '/' + id,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.status === 200) {
                        $('#table-data' + id).remove();
                        alert('Deleted successfully!');
                    } else {
                        alert('Delete failed. Please try again.');
                    }
                },
                error: function () {
                    alert('Something went wrong!');
                }
            });
        }
    }
</script>
@endpush

