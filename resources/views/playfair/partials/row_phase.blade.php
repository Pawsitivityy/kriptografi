<div class="card shadow-sm mt-4">
    <div class="card-header">Hasil Tahap Baris</div>
    <div class="card-body">
        <p><strong>Digraf:</strong> {{ implode(' | ', $row_phase['pairs']) }}</p>
        <p><strong>Hasil sementara:</strong> {{ $row_phase['ciphertext_block'] }}</p>
        <p><strong>Trace Baris:</strong></p>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pasangan</th>
                    <th>Posisi Awal</th>
                    <th>Hasil Baris</th>
                    <th>Posisi Baris</th>
                    <th>Final Sementara</th>
                </tr>
            </thead>
            <tbody>
                @foreach($row_phase['trace'] as $item)
                <tr>
                    <td>{{ $item['original_pair'] }}</td>
                    <td>{{ $item['original_pos'] }}</td>
                    <td>{{ $item['row_pair'] }}</td>
                    <td>{{ $item['row_pos'] }}</td>
                    <td>{{ $item['final_pair'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <form action="{{ route('playfair.encrypt.column') }}" method="POST" class="mt-3">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
            <input type="hidden" name="row_cipher" value="{{ $row_phase['ciphertext_block'] }}">
            <button type="submit" class="btn btn-success">Lanjut Enkripsi Tahap Kolom</button>
        </form>
    </div>
</div>