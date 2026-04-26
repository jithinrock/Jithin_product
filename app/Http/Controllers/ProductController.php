<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate();
        return view('products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        do{
            $product_code = rand(10000,99999);
        }while(Product::where('product_code',$product_code)->exists());

        return view('products.create',compact('product_code'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        // Handle image uploads
        // dd($request->all());
        $data_product = $request->except(['inventories', 'images', '_token']);

        if ($request->hasFile('images')) {
            $path = [];
            foreach ($request->file('images') as $no => $image) {
                $path[] = $image->storeAs('products', $no, 'public');
            }
            $data_product['images'] = $path;
        }

        // Create the product
        $product = Product::create($data_product);

        // Create inventory records linked to the product
        $inventory_details = $request->input('inventories', []);
        foreach ($inventory_details as $inventory) {
            $product->inventories()->create($inventory);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::with('inventories')->findOrFail($id);
        return view('products.edit',compact('product'));    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProductRequest $request, string $id)
    {
         $data_product = $request->except(['inventories', 'images', '_token', '_method']);
// dd($request->all());
        if ($request->hasFile('images')) {
            $path = [];
            foreach ($request->file('images') as $no => $image) {
                $path[] = $image->storeAs('products', $no, 'public');
            }
            $data_product['images'] = $path;
        }

        // Read the product and update
        $product = Product::findOrFail($id);
        $product->update($data_product);
        // Update inventory records linked to the product
        $product->inventories()->delete();

        $inventory_details = $request->input('inventories', []);
        foreach ($inventory_details as $inventory) {
            $product->inventories()->create($inventory);
        }
       

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully');
    }

    /**
     * Get the states according to the country chosen
     */
    public function getStates($country)
    {
        // dd($country);
        $states = config('location')[$country] ?? [];
        return response()->json($states);
    }

    /**
     * View the soft-deleted products
     */
    public function viewSoftDeleted(){
        $products = Product::onlyTrashed()->get();
        return view('products.viewSoftDeleted',compact('products'));
        
    }

    /**
     * Restore the product
     */
    public function restore($id){
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route('products.index')->with('success','Product restored successfully');
    }

    /**
     * Restore the product
     */
    public function forceDelete($id){
        $product = Product::onlyTrashed()->findOrFail($id);
        if($product->images){
            foreach($product->images as $image){
                \Storage::disk('public')->delete($image);
            }
        }
        $product->forceDelete();
        return redirect()->route('products.viewSoftDeleted')->with('success','Product deleted permanently');
    }

}