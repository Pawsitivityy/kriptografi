@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">Enkripsi Pesan Playfair</div>
    <div class="card-body">
        <form id="encrypt-form" action="{{ route('playfair.encrypt.row') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Key</label>
                <input
                    type="text"
                    name="key"
                    class="form-control"
                    value="{{ old('key', $key ?? '') }}">
                @error('key')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Plaintext</label>
                <textarea
                    name="plaintext"
                    rows="3"
                    class="form-control">{{ old('plaintext', $plaintext ?? '') }}</textarea>
                @error('plaintext')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Proses Baris</button>
        </form>
    </div>
</div>

{{-- Tahap enkripsi baris --}}
@if(isset($row_phase))
@include('playfair.partials.row_phase', [
'row_phase' => $row_phase,
'key' => $key
])
@endif

{{-- Tahap enkripsi kolom --}}
@if(isset($column_phase))
@include('playfair.partials.column_phase', [
'column_phase' => $column_phase,
'key' => $key
])
@endif

{{-- Tahap dekripsi kolom --}}
@if(isset($column_phase_decrypt))
@include('playfair.partials.decrypt_column_phase', [
'column_phase_decrypt' => $column_phase_decrypt,
'key' => $key
])
@endif

{{-- Tahap dekripsi baris / hasil akhir plaintext --}}
@if(isset($decrypt_phase))
@include('playfair.partials.decrypt_phase', [
'decrypt_phase' => $decrypt_phase,
'key' => $key
])
@endif
@endsection