@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Kelola Aturan</span>
                        <a href="{{ route('rules.create') }}" class="btn btn-primary btn-sm">Tambah Aturan</a>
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
                                        <th>Kondisi Aturan</th>
                                        <th>Nilai Output</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rules as $index => $rule)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                IF
                                                @foreach ($rule->conditions as $i => $condition)
                                                    {{ $condition->symptom->name }} is
                                                    {{ strtoupper($condition->membership_type) }}
                                                    @if ($i < count($rule->conditions) - 1)
                                                        AND
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td>{{ $rule->output_value }}</td>
                                            <td>
                                                <a href="{{ route('rules.edit', $rule->id) }}"
                                                    class="btn btn-sm btn-info">Edit</a>
                                                <form action="{{ route('rules.destroy', $rule->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus aturan ini?')">Hapus</button>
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
