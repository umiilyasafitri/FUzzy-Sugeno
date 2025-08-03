@extends('layouts.app')

@section('content')
    <style>
        body {
            background-image: url('https://i.ibb.co/YydKdfq/kebun-cabai-lucu.jpg'); /* Ganti dengan gambar lucu */
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.3); /* Supaya teks tetap terbaca */
            z-index: -1;
        }

        .custom-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .custom-header {
            background: linear-gradient(90deg, #ff9a9e, #fad0c4); /* pink pastel */
            color: #fff;
            font-weight: bold;
            font-size: 1.3rem;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .custom-badge {
            font-size: 1rem;
            padding: 0.5rem 1rem;
        }

        .btn-outline-success {
            border-radius: 30px;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card custom-card">
                    <div class="card-header custom-header d-flex align-items-center">
                       🌶️ Hasil Evaluasi Kesehatan Tanaman Cabai 🌶️
                    </div>

                    <div class="card-body">
                        <h3>Skor Kesehatan: 
                            <span class="badge bg-primary custom-badge">{{ $score }}/100</span>
                        </h3>

                        <p>Status Kesehatan:
                            @if ($status == 'Buruk')
                                <span class="badge bg-danger custom-badge">{{ $status }}</span>
                            @elseif($status == 'Sedang')
                                <span class="badge bg-warning text-dark custom-badge">{{ $status }}</span>
                            @else
                                <span class="badge bg-success custom-badge">{{ $status }}</span>
                            @endif
                        </p>

                        <hr>

                        <h4 class="text-success mt-4">📋 Dokumentasi Perhitungan</h4>

                        <div class="mt-3">
                            <h5>1. Nilai Input:</h5>
                            <ul class="list-group list-group-flush">
                                @foreach ($symptoms as $symptom)
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>{{ $symptom->name }}</strong>
                                        <span>{{ $inputs[$symptom->id] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="mt-4">
                            <h5>2. Hasil Fuzzifikasi:</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center">
                                    <thead class="table-success">
                                        <tr>
                                            <th>Gejala</th>
                                            <th>Low</th>
                                            <th>Medium</th>
                                            <th>High</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($symptoms as $symptom)
                                            <tr>
                                                <td>{{ $symptom->name }}</td>
                                                <td>{{ number_format($details['membership_degrees'][$symptom->id]['low'] ?? 0, 2) }}</td>
                                                <td>{{ number_format($details['membership_degrees'][$symptom->id]['medium'] ?? 0, 2) }}</td>
                                                <td>{{ number_format($details['membership_degrees'][$symptom->id]['high'] ?? 0, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h5>3. Hasil Defuzzifikasi:</h5>
                            <p><strong>Total:</strong> {{ number_format($details['total'], 2) }}</p>
                            <p><strong>Total Alpha:</strong> {{ number_format($details['total_alpha'], 2) }}</p>
                            <p><strong>Skor:</strong> {{ number_format($details['total'], 2) }} / {{ number_format($details['total_alpha'], 2) }} = 
                                <span class="text-primary fw-bold">{{ $score }}</span>
                            </p>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="{{ route('consultation') }}" class="btn btn-outline-success btn-lg">
                                🔄 Konsultasi Ulang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
