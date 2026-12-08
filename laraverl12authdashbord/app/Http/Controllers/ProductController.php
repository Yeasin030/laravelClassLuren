<?php

namespace App\Http\Controllers;

use App\Models\Categroy;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all(); 
        return view('backend.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()

    {
        $categories = Categroy::all();
        return view('backend.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $Product = new Product;

        $request->validate(
            [
                'name' => 'max:255',
                'description' => 'max:255',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'category' => 'required|integer|exists:categroys,id',
                'feature_photo' => 'image|mimes:jpeg,png,jpg|max:2048 ',
            ]
        );
       
        $imageName = 'PR' . time() . '.' . $request->feature_photo->extension();
        //upload photo
        $request->file('feature_photo')->move(public_path('backend/feature_photo'), $imageName);

        $Product->name = $request->name;
        $Product->Description = $request->details;
        $Product->price = $request->price;
        $Product->Quantity = $request->quantity;
        $Product->category_id= $request->category;
        $Product->feature_photo = 'backend/feature_photo/' . $imageName;

        // dd($Product);

        $Product->save();
        return redirect("/products")->with('success', 'new product addes successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        
        return view('backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //dd($product);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
