@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Daftar Menu</h2>

<div class="grid grid-cols-1 gap-4">
    @foreach($menus as $menu)
    <div class="bg-white rounded-lg shadow p-4 flex items-center">
        @if($menu->foto)
            <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama_menu }}" class="w-20 h-20 object-cover rounded-md">
        @else
            <div class="w-20 h-20 bg-gray-200 rounded-md flex items-center justify-center text-gray-500 text-xs">No Foto</div>
        @endif
        
        <div class="ml-4 flex-1">
            <h3 class="font-semibold">{{ $menu->nama_menu }}</h3>
            <p class="text-blue-600 font-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500">Stok: {{ $menu->stok }}</p>
        </div>

        @if($menu->stok > 0)
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">Tambah</button>
        @else
        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold">Habis</span>
        @endif
    </div>
    @endforeach
</div>
@endsection