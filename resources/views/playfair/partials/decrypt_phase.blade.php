<div class="card shadow-sm mt-4">
    <div class="card-header bg-success text-white">Hasil Dekripsi Tahap Baris</div>
    <div class="card-body">
        <p><strong>Digraf:</strong> {{ implode(' | ', $decrypt_phase['pairs']) }}</p>
        <p><strong>Hasil Akhir Plaintext:</strong> {{ $decrypt_phase['plaintext_block'] }}</p>
        <p><strong>Trace Dekripsi Baris:</strong></p>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pasangan Setelah Dekripsi Kolom</th>
                    <th>Posisi Awal</th>
                    <th>Hasil Final</th>
                </tr>
            </thead>
            <tbody>
                @foreach($decrypt_phase['trace'] as $item)
                <tr>
                    <td>{{ $item['original_pair'] }}</td>
                    <td>{{ $item['original_pos'] }}</td>
                    <td>{{ $item['final_pair'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>