<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Menu;
use Illuminate\Http\Request;

class PenjualController extends Controller
{
    public function dashboard()
    {
        $pesananBaru = Pesanan::whereIn('status', ['Diterima', 'Diproses'])->orderBy('waktu_pesan', 'asc')->get();
        return view('penjual.dashboard', compact('pesananBaru'));
    }

    public function ubahStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = $request->status;
        $pesanan->save();

        return back()->with('success', 'Status pesanan berhasil diubah.');
    }

    public function kelolaMenu()
    {
        $menus = Menu::all();
        return view('penjual.menu', compact('menus'));
    }

    public function toggleMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->tersedia = !$menu->tersedia;
        $menu->save();

        return back();
    }
}
