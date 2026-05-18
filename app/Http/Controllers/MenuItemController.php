<?php
namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menus = MenuItem::latest()->paginate(15);
        return view('menu.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'category' => 'required|in:Makanan,Minuman',
            'price'    => 'required|integer|min:0',
            'image'    => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'category', 'price');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        MenuItem::create($data);
        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }
}