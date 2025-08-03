@extends('layouts.app')

@section('content')
    <style>
        body {
            background: linear-gradient(270deg, #e8f5e9, #ffffff, #e0f7fa);
    background-size: 600% 600%;
    animation: gradientAnimation 15s ease infinite;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border: none;
        }

        .card-header {
            background-color: #3498db; /* Biru */
            color: white;
            font-size: 1.25rem;
            font-weight: bold;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            text-align: center;
        }

        label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #27ae60;
            border: none;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #1e8449;
        }

        .alert-info {
            background-color: #d1f2eb;
            color: #117a65;
            border: 1px solid #a3e4d7;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        🌶️ Konsultasi Kesehatan Tanaman Cabai 🌶️
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('diagnose') }}">
                            @csrf

                            <div class="alert alert-info">
                                Silakan masukkan nilai untuk setiap gejala pada tanaman cabai Anda.
                            </div>

                            @foreach ($symptoms as $symptom)
                                <div class="form-group mb-3">
                                    <label>{{ $symptom->name }}
                                        ({{ $symptom->min_range }} - {{ $symptom->max_range }}):</label>
                                    <input type="number"
                                        class="form-control @error('symptoms.' . $symptom->id) is-invalid @enderror"
                                        name="symptoms[{{ $symptom->id }}]" min="{{ $symptom->min_range }}"
                                        max="{{ $symptom->max_range }}" step="0.1"
                                        value="{{ old('symptoms.' . $symptom->id) }}" required>

                                    @error('symptoms.' . $symptom->id)
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="form-group text-center mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    🔍 Diagnosa Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
