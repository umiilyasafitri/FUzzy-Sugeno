@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Tambah Aturan Baru</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('rules.store') }}" id="ruleForm">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="output_value">Nilai Output (0-100):</label>
                                <input type="number" step="0.01" min="0" max="100"
                                    class="form-control @error('output_value') is-invalid @enderror" id="output_value"
                                    name="output_value" value="{{ old('output_value') }}" required>
                                @error('output_value')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <h5 class="mt-4">Kondisi:</h5>
                            <p class="text-muted">Tambahkan kondisi untuk aturan ini (IF ... AND ... THEN)</p>

                            <div id="conditions-container">
                                @if (old('conditions'))
                                    @foreach (old('conditions') as $i => $condition)
                                        <div class="card mb-3 condition-card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label>Gejala:</label>
                                                            <select name="conditions[{{ $i }}][symptom_id]"
                                                                class="form-control" required>
                                                                <option value="">Pilih Gejala</option>
                                                                @foreach ($symptoms as $symptom)
                                                                    <option value="{{ $symptom->id }}"
                                                                        {{ $condition['symptom_id'] == $symptom->id ? 'selected' : '' }}>
                                                                        {{ $symptom->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label>Keanggotaan:</label>
                                                            <select name="conditions[{{ $i }}][membership_type]"
                                                                class="form-control" required>
                                                                @foreach ($membershipTypes as $type)
                                                                    <option value="{{ $type }}"
                                                                        {{ $condition['membership_type'] == $type ? 'selected' : '' }}>
                                                                        {{ ucfirst($type) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 d-flex align-items-end">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm remove-condition">Hapus</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="card mb-3 condition-card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label>Gejala:</label>
                                                        <select name="conditions[0][symptom_id]" class="form-control"
                                                            required>
                                                            <option value="">Pilih Gejala</option>
                                                            @foreach ($symptoms as $symptom)
                                                                <option value="{{ $symptom->id }}">{{ $symptom->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label>Keanggotaan:</label>
                                                        <select name="conditions[0][membership_type]" class="form-control"
                                                            required>
                                                            @foreach ($membershipTypes as $type)
                                                                <option value="{{ $type }}">{{ ucfirst($type) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 d-flex align-items-end">
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm remove-condition">Hapus</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <button type="button" id="add-condition" class="btn btn-success">+ Tambah Kondisi</button>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('rules.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let conditionCount = document.querySelectorAll('.condition-card').length;

            // Add condition
            document.getElementById('add-condition').addEventListener('click', function() {
                const container = document.getElementById('conditions-container');
                const template = `
                <div class="card mb-3 condition-card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Gejala:</label>
                                    <select name="conditions[${conditionCount}][symptom_id]" class="form-control" required>
                                        <option value="">Pilih Gejala</option>
                                        @foreach ($symptoms as $symptom)
                                            <option value="{{ $symptom->id }}">{{ $symptom->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label>Keanggotaan:</label>
                                    <select name="conditions[${conditionCount}][membership_type]" class="form-control" required>
                                        @foreach ($membershipTypes as $type)
                                            <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-sm remove-condition">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
                container.insertAdjacentHTML('beforeend', template);
                conditionCount++;

                // Re-bind event listeners
                bindRemoveCondition();
            });

            // Remove condition
            function bindRemoveCondition() {
                document.querySelectorAll('.remove-condition').forEach(button => {
                    button.addEventListener('click', function() {
                        if (document.querySelectorAll('.condition-card').length > 1) {
                            this.closest('.condition-card').remove();
                        } else {
                            alert('Minimal satu kondisi diperlukan');
                        }
                    });
                });
            }

            // Initial binding
            bindRemoveCondition();
        });
    </script>
@endsection
