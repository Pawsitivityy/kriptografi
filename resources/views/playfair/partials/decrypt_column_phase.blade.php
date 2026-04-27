<div class="card shadow-sm mt-4">
    <div class="card-header bg-warning">Hasil Dekripsi Tahap Kolom</div>
    <div class="card-body">
        <p><strong>Digraf:</strong> {{ implode(' | ', $column_phase_decrypt['pairs']) }}</p>
        <p><strong>Hasil setelah rollback kolom:</strong> {{ $column_phase_decrypt['column_phase_block'] }}</p>
        <p><strong>Trace Dekripsi Kolom:</strong></p>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pasangan Cipher</th>
                    <th>Posisi Awal</th>
                    <th>Hasil Setelah Dekripsi Kolom</th>
                </tr>
            </thead>
            <tbody>
                @foreach($column_phase_decrypt['trace'] as $item)
                <tr>
                    <td>{{ $item['original_pair'] }}</td>
                    <td>{{ $item['original_pos'] }}</td>
                    <td>{{ $item['after_column'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <form action="{{ route('playfair.decrypt.row') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <input type="hidden" name="ciphertext_after_column" value="{{ $column_phase_decrypt['column_phase_block'] }}">
            <button type="submit" class="btn btn-danger">Lanjut Dekripsi Tahap Baris</button>
        </form>
    </div>
</div>