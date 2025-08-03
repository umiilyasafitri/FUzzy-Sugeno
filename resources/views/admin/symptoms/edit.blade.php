@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Edit Gejala</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('symptoms.update', $symptom->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="name">Nama Gejala:</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $symptom->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="min_range">Nilai Minimum:</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('min_range') is-invalid @enderror" id="min_range"
                                    name="min_range" value="{{ old('min_range', $symptom->min_range) }}" required>
                                @error('min_range')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="max_range">Nilai Maksimum:</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('max_range') is-invalid @enderror" id="max_range"
                                    name="max_range" value="{{ old('max_range', $symptom->max_range) }}" required>
                                @error('max_range')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <h5 class="mt-4">Fungsi Keanggotaan:</h5>

                            @foreach ($symptom->memberships as $membership)
                                <div class="card mb-3">
                                    <div class="card-header">{{ ucfirst($membership->type) }}</div>
                                    <div class="card-body">
                                        <input type="hidden" name="memberships[{{ $membership->id }}][type]"
                                            value="{{ $membership->type }}">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nilai Minimum:</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                        name="memberships[{{ $membership->id }}][min_val]"
                                                        value="{{ old('memberships.' . $membership->id . '.min_val', $membership->min_val) }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nilai Maksimum:</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                        name="memberships[{{ $membership->id }}][max_val]"
                                                        value="{{ old('memberships.' . $membership->id . '.max_val', $membership->max_val) }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('symptoms.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
