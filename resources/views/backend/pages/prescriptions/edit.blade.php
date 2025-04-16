@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Edit {{ $pageHeader['title'] }}</h2>

    @include('backend.layouts.partials.message')

    <form action="{{ route($pageHeader['update_route'], $prescription->id) }}" method="POST">
        @csrf
        @method('PUT')

        
        <div class="mb-3">
            <label for="doctor_id" class="form-label">Select Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" id="doctor_id" class="form-control" required>
                <option value="">-- Choose Doctor --</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ $prescription->doctor_id == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->name }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="diagnosis" class="form-label">Diagnosis <span class="text-danger">*</span></label>
            <input type="text" name="diagnosis" id="diagnosis" value="{{ old('diagnosis', $prescription->diagnosis) }}" class="form-control" required>
            @error('diagnosis')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="investigation" class="form-label">Investigation</label>
            <input type="text" name="investigation" id="investigation" value="{{ old('investigation', $prescription->investigation) }}" class="form-control">
            @error('investigation')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drugs" class="form-label">Select Drugs <span class="text-danger">*</span></label>
            <select name="drugs[]" id="drugs" class="form-control" multiple required>
                @foreach($drugs as $drug)
                    <option value="{{ $drug->id }}"
                        @if(in_array($drug->id, $prescription->drugs->pluck('id')->toArray())) selected @endif>
                        {{ $drug->drug_name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple drugs.</small>
            @error('drugs')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Update Prescription</button>
        <a href="{{ route($pageHeader['index_route']) }}" class="btn btn-secondary ms-2">Back to List</a>
    </form>
</div>
@endsection
