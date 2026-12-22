<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductCustomer;

class ProductCustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataProductCustomer = ProductCustomer::orderBy('created_at', 'desc')->get();

        return view('admin.product-customer-all', compact('dataProductCustomer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dataProductCustomer = ProductCustomer::find($id);

        return view('admin.product-customer-detail', compact('dataProductCustomer', 'id'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dataProductCustomer = ProductCustomer::find($id);
        $dataProduct = Product::where(['unique_code' => $request->no_serial_controller . '-' . $request->no_serial_motor])->first();


        $dataProductCustomer->update([
            'no_serial_controller' => $request->no_serial_controller,
            'no_serial_motor' => $request->no_serial_motor,
            'nama_pembeli' => $request->nama_pembeli,
            'alamat' => $request->alamat,
        ]);

        // $dataProduct->update([
        //     'unique_code' => $request->no_serial_controller . '-' . $request->no_serial_motor,
        // ]);

        return redirect()->back()->with('success', 'Data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}