<div class="card shadow-sm mt-4">
    <div class="card-header">Hasil Tahap Kolom</div>
    <div class="card-body">
        <p><strong>Digraf:</strong> {{ implode(' | ', $column_phase['pairs']) }}</p>
        <p><strong>Hasil akhir Kolom:</strong> {{ $column_phase['ciphertext_block'] }}</p>
        <p><strong>Trace Kolom:</strong></p>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pasangan</th>
                    <th>Posisi Awal</th>
                    <th>Hasil Kolom</th>
                    <th>Posisi Kolom</th>
                    <th>Final Pair</th>
                </tr>
            </thead>
            <tbody>
                @foreach($column_phase['trace'] as $item)
                <tr>
                    <td>{{ $item['original_pair'] }}</td>
                    <td>{{ $item['original_pos'] }}</td>
                    <td>{{ $item['column_pair'] }}</td>
                    <td>{{ $item['column_pos'] }}</td>
                    <td>{{ $item['final_pair'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tombol konfirmasi untuk lanjut ke dekripsi tahap kolom --}}
        <form action="{{ route('playfair.decrypt.column') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <input type="hidden" name="ciphertext" value="{{ $column_phase['ciphertext_block'] }}">
            <button type="submit" class="btn btn-warning">Lanjut Dekripsi Tahap Kolom</button>
        </form>
    </div>
</div>