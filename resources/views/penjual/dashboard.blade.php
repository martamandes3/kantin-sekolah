<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - Kantin SMA Maniamas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#161614] text-white p-4">
    <h1 class="text-xl font-bold mb-4 text-[#5FB5D6]">Pesanan Masuk</h1>
    
    @foreach($pesananBaru as $pesanan)
    <div class="bg-[#1C1C1A] border border-gray-700 rounded-lg p-4 mb-4">
        <p class="font-bold">Antrean #{{ $pesanan->nomor_antrean }} - {{ $pesanan->nama_pemesan }}</p>
        <p class="text-sm text-gray-400">Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        <form action="{{ route('penjual.status', $pesanan->id_pesanan) }}" method="POST" class="mt-3 flex gap-2">
            @csrf
            <select name="status" class="bg-gray-800 rounded px-2 py-1 text-sm">
                <option value="Diterima" {{ $pesanan->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Diproses" {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Siap" {{ $pesanan->status == 'Siap' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="Selesai" {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="bg-[#5FB5D6] text-[#161614] px-3 py-1 rounded text-sm font-bold">Simpan</button>
        </form>
    </div>
    @endforeach
</body>
</html>
