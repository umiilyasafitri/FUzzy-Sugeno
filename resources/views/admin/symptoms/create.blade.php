@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Tambah Gejala Baru</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('symptoms.store') }}">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="name">Nama Gejala:</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required>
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
                                    name="min_range" value="{{ old('min_range', 0) }}" required>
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
                                    name="max_range" value="{{ old('max_range', 100) }}" required>
                                @error('max_range')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <p>Fungsi keanggotaan default akan dibuat otomatis:</p>
                                <ul>
                                    <li>Low: [min, min + (max-min)/3]</li>
                                    <li>Medium: [min + (max-min)/4, min + (max-min)*3/4]</li>
                                    <li>High: [min + (max-min)*2/3, max]</li>
                                </ul>
                                <p>Anda dapat mengubah fungsi keanggotaan setelah gejala dibuat.</p>
                            </div>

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
