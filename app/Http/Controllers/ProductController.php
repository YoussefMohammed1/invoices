<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\section;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = product::all();
        $sections = section::all();
        return view("products.products", compact("products", "sections"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'product_name' => 'required|max:255',
            'description' => 'required',
            "section_id" => 'required|exists:sections,id'
        ]);
        product::create([
            "product_name" => $request->product_name,
            "section_id" => $request->section_id,
            "description" => $request->description
        ]);

        session()->flash("Add", "تم اضافه المنتج بنجاح");
        return redirect("/products");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $exists = product::where("product_name", $request->edit_product_name)
                            ->where("section_id",  $request->section_id)
                            ->where("id", "!=", $request->id)->exists();

        if(!$exists) {
            $product = product::findorFail($request->id);

            $product->update([
                "product_name" =>$request->edit_product_name,
                "description" =>$request->edit_description,
                "section_id" => $request->section_id
            ]);

            session()->flash("Edit", "تم تعديل المنتج بنجاح");
            return redirect("/products");
        }else {

            session()->flash("Error", "المنتج مسجل مسبقا");
            return redirect("/products");
        }



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        product::findorFail($request->id)->delete();
        session("Delete", "تم حذف المنتج بنجاح");
        return redirect("/products");
    }
}
