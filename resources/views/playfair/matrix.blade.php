{{-- matrix.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">Generator Matriks 5x5 Playfair</div>
    <div class="card-body">
        <form action="{{ route('playfair.matrix.generate') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Key</label>
                <input type="text" name="key" class="form-control" value="{{ old('key', $key ?? '') }}">
                @error('key')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-success">Generate Matriks</button>
        </form>
    </div>
</div>

@if(isset($matrix))
<div class="card shadow-sm mt-4">
    <div class="card-header">Hasil Matriks</div>
    <div class="card-body">
        <p><strong>Key Normalisasi:</strong> {{ $key }}</p>
        <p><em>Catatan:</em> Huruf ganjil akan ditambahkan X, huruf sama berturut-turut diganti X, J diganti I, looping ke awal jika perlu.</p>
        @foreach($matrix as $row)
            <div class="d-flex mb-1">
                @foreach($row as $cell)
                    <div class="matrix-cell">{{ $cell }}</div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection