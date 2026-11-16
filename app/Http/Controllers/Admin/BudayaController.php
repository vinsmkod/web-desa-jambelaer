<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BudayaModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudayaController extends Controller
{
    public function index()
    {
        $budayaList = BudayaModel::orderBy('urutan')->orderBy('budaya_id')->paginate(5)->withQueryString();
        return view('admin.budaya.index', compact('budayaList'));
    }

    public function create()
    {
        return view('admin.budaya.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => ['required', 'string', 'max:50'],
            'title'    => ['required', 'string', 'max:100'],
            'excerpt'  => ['required', 'string', 'max:255'],
            'desc'     => ['required', 'string'],
            'img'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'urutan'   => ['nullable', 'integer', 'min:0'],
        ]);

        $imgPath = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = 'budaya_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/budaya'), $filename);
            $imgPath = '/uploads/budaya/' . $filename;
        }

        BudayaModel::create([
            'created_by' => Auth::id(),
            'kategori'   => $request->kategori,
            'title'      => $request->title,
            'excerpt'    => $request->excerpt,
            'desc'       => $request->desc,
            'img'        => $imgPath,
            'urutan'     => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.budaya.index')->with('success', 'Budaya baru berhasil ditambahkan!');
    }

    public function edit(BudayaModel $budaya)
    {
        return view('admin.budaya.edit', compact('budaya'));
    }

    public function update(Request $request, BudayaModel $budaya)
    {
        $request->validate([
            'kategori' => ['required', 'string', 'max:50'],
            'title'    => ['required', 'string', 'max:100'],
            'excerpt'  => ['required', 'string', 'max:255'],
            'desc'     => ['required', 'string'],
            'img'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'urutan'   => ['nullable', 'integer', 'min:0'],
        ]);

        $imgPath = $budaya->img;
        if ($request->hasFile('img')) {
            if ($imgPath) {
                $cleanOld = ltrim($imgPath, '/\\');
                if (!str_starts_with($cleanOld, 'uploads/img/') && file_exists(public_path($cleanOld))) {
                    @unlink(public_path($cleanOld));
                }
            }
            $file = $request->file('img');
            $filename = 'budaya_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/budaya'), $filename);
            $imgPath = '/uploads/budaya/' . $filename;
        }

        $budaya->update([
            'kategori' => $request->kategori,
            'title'    => $request->title,
            'excerpt'  => $request->excerpt,
            'desc'     => $request->desc,
            'img'      => $imgPath,
            'urutan'   => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.budaya.index')->with('success', 'Data budaya berhasil diperbarui!');
    }

    public function destroy(BudayaModel $budaya)
    {
        if ($budaya->img) {
            $cleanOld = ltrim($budaya->img, '/\\');
            if (!str_starts_with($cleanOld, 'uploads/img/') && file_exists(public_path($cleanOld))) {
                @unlink(public_path($cleanOld));
            }
        }
        $budaya->delete();

        return redirect()->route('admin.budaya.index')->with('success', 'Budaya berhasil dihapus!');
    }
}
