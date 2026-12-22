<?php

namespace App\Http\Controllers;

use App\Models\ExampleImage;
use Illuminate\Http\Request;

class ExampleImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $image = ExampleImage::all();
        return view('admin.example-image', compact('image'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = ExampleImage::find($id);

        $nama = $data->nama_gambar;

        $file = $request->file('gambar');
        $gambar = $nama . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('guest-assets/example'), $gambar);
        if ($data->gambar) {
            $oldImage = $data->gambar;
            unlink(public_path('guest-assets/example/' . $oldImage));
        }

        $data->update([
            'image' => $gambar,
        ]);

        return redirect()->back()->with('success', 'Image updated successfully');
    }

}