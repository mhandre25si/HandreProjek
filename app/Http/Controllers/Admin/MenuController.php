<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_menu'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_menu,id',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|integer|min:0',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function index()
    {
        return view('admin.menu.index', ['menu' => Menu::with('kategori')->latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.menu.create', ['kategori' => KategoriMenu::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        }

        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('sukses', 'Menu ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', ['menu' => $menu, 'kategori' => KategoriMenu::all()]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->aturan());
        $data['status'] = $request->boolean('status');

        if ($request->hasFile('foto')) {
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = $request->file('foto')->store('menu', 'public');
        } else {
            unset($data['foto']);
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('sukses', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->detailPesanan()->exists()) {
            return back()->withErrors(['menu' => 'Menu sudah pernah dipesan, nonaktifkan saja lewat Ubah.']);
        }

        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }
        $menu->delete();

        return back()->with('sukses', 'Menu dihapus.');
    }
}