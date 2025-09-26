<?php

namespace App\Http\Controllers;

use App\Models\Addcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AddcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_category()
    {
        return view('Product.Category.addCategory');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store_category(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'ProductCategory'=>'required|string|max:255',
            'status'=>'required|in:Active,Inactive'
        ]);
        if($validator->fails())
        {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $Addcategory = new Addcategory();
        $Addcategory->category = $request->ProductCategory;
        $Addcategory->status = $request->status;
        $Addcategory->save();
        return redirect()->route('Product.Category.addCategory')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Addcategory $addcategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Addcategory $addcategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Addcategory $addcategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Addcategory $addcategory)
    {
        //
    }
}
