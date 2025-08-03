@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Kelola Gejala</span>
                        <a href="{{ route('symptoms.create') }}" class="btn btn-primary btn-sm">Tambah Gejala</a>
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Gejala</th>
                                        <th>Range Min</th>
                                        <th>Range Max</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($symptoms as $index => $symptom)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $symptom->name }}</td>
                                            <td>{{ $symptom->min_range }}</td>
                                            <td>{{ $symptom->max_range }}</td>
                                            <td>
                                                <a href="{{ route('symptoms.edit', $symptom->id) }}"
                                                    class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('symptoms.destroy', $symptom->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus gejala ini?')">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
