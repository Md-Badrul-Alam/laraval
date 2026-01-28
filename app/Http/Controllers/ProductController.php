<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Exception;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::latest()->get();
        return view('home', compact('products'));
    }

    // Store product
    public function postProduct(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $imageName = null;

            if ($request->hasFile('image')) {
                $imageName = time().'.'.$request->image->extension();
                $request->image->move(public_path('images'), $imageName);
            }

            Product::create([
                'name'  => $request->name,
                'price' => $request->price,
                'image' => $imageName,
            ]);

            flash()->success('Product added successfully!');
        } catch (Exception $e) {
            flash()->error('Product add failed!');
        }

        return redirect('/');
    }

    // Update status
    public function updateStatus($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->update([
                'complete' => !$product->complete
            ]);

            flash()->success('Status updated!');
        } catch (Exception $e) {
            flash()->error('Status update failed!');
        }

        return redirect('/');
    }

    // Edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('update', compact('product'));
    }

    // Update product
    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $product = Product::findOrFail($id);
            $imageName = $product->image;

            if ($request->hasFile('image')) {
                if ($product->image && file_exists(public_path('images/'.$product->image))) {
                    unlink(public_path('images/'.$product->image));
                }

                $imageName = time().'.'.$request->image->extension();
                $request->image->move(public_path('images'), $imageName);
            }

            $product->update([
                'name'  => $request->name,
                'price' => $request->price,
                'image' => $imageName,
            ]);

            flash()->success('Product updated successfully!');
        } catch (Exception $e) {
            flash()->error('Product update failed!');
        }

        return redirect('/');
    }

    // Delete product
    public function deleteProduct($id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->image && file_exists(public_path('images/'.$product->image))) {
                unlink(public_path('images/'.$product->image));
            }

            $product->delete();
            flash()->success('Product deleted successfully!');
        } catch (Exception $e) {
            flash()->error('Product delete failed!');
        }

        return redirect('/');
    }
}