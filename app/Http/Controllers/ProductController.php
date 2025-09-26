<?php

namespace App\Http\Controllers;

use App\Models\Addcategory;
use App\Models\Product;
use Faker\Core\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product ::orderBy('id','asc')->get();
        return view('Product.index',[
            'products'=>$products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('Product.create');
         $cat = Addcategory::orderBy('id','asc')->get();
        return view('Product.create',[
            'addcategories'=>$cat
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'product_name'=>'required',
            'price'=>'required|numeric',
            'image'=>'image|mimes:jpeg,jpg,png|max:2048',
            'description'=>'required',
            'status'=>'required'
        ]);

        if($validator->fails())
        {
            return  redirect()->back()->withErrors($validator)->withInput();
             // return redirect(route('Product/create'))->withErrors($validator)->withInput();
        }
        $product = new Product();
        $product->name = $request->product_name;
        $product->price=$request->price;
        $product->description = $request->description;
        $product->status = $request->status;
        $product->save();

        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('Uploads/product_img'),$filename);
            $product->image = $filename;
            $product->save();
        }
         
        return redirect()->route('Product.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('Product.edit',[
            'product'=>$product
]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id,Request $request)
    {
        $product = Product::findOrFail($id);
        $old_image = $product->image;
        
        $validator = Validator::make($request->all(),[
            'product_name'=>'required',
            'price'=>'required|numeric',
            'image'=>'image|mimes:jpeg,jpg,png|max:2048',
            'description'=>'required',
            'status'=>'required'
        ]);

        if($validator->fails())
        {
            // return  redirect()->back($product->id)->withErrors($validator)->withInput(  );
             return redirect(route('Product.edit', $product->id))->withErrors($validator)->withInput();
        }

        $product->name = $request->product_name;
        $product->price=$request->price;
        $product->description = $request->description;
        $product->status = $request->status;
        $product->save();

        if($request->hasFile('image'))
        {
            if($old_image != null && file_exists(public_path('Uploads/product_img/'.$old_image)))
            {
                unlink(public_path('Uploads/product_img/'.$old_image));
            }
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('Uploads/product_img'),$filename);
            $product->image = $filename;
            $product->save();
        }
        
         
        return redirect(route( 'Product.index'))->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $product = Product::findOrFail($id);
        if($product->image != null && file_exists(public_path('Uploads/product_img/'.$product->image)))
        {
            unlink(public_path('Uploads/product_img/'.$product->image));
        }   
        $product->delete();
        return redirect()->route('Product.index')->with('success', 'Product deleted successfully.');
    }
   
}
