<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create() {
        return view('admin.products.create');
    }

    public function store(Request $request) {

        $request->validate([
            'name'=>'required',
            'category'=>'required',
            'price'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);

        $imageName = null;

        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
        }

        Product::create([
            'name'=>$request->name,
            'category'=>$request->category,
            'description'=>$request->description,
            'stock'=>$request->stock,
            'price'=>$request->price,
            'image'=>$imageName
        ]);

        return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan')
        ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product) {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product) {

        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);

        $imageName = $product->image;

        if($request->hasFile('image')){
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/products'), $imageName);
        }

        $product->update([
            'name'=>$request->name,
            'category'=>$request->category,
            'description'=>$request->description,
            'stock'=>$request->stock,
            'price'=>$request->price,
            'image'=>$imageName
        ]);

        return redirect()->route('admin.products.index')->with('success','Produk diperbarui')
        ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Produk dihapus')
        ->with('success', 'Produk berhasil dihapus!');
    }
    public function show($id)
{
    $product = Product::findOrFail($id);
    return view('admin.products.show', compact('product'));
}

}
