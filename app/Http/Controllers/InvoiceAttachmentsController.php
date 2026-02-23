<?php

namespace App\Http\Controllers;

use App\Models\invoice_attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class InvoiceAttachmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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

        $file_name = $request->file("pic")->getClientOriginalName();
        $path = $request->file("pic")->storeAs($request->invoice_number, $file_name, "public_upload");
        invoice_attachments::create([
            "file_name" => $file_name,
            "invoice_number" => $request->invoice_number,
            "created_by" => Auth::user()->name,
            "invoice_id" => $request->invoice_id
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\invoice_attachments  $invoice_attachments
     * @return \Illuminate\Http\Response
     */
    public function show(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\invoice_attachments  $invoice_attachments
     * @return \Illuminate\Http\Response
     */
    public function edit(invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\invoice_attachments  $invoice_attachments
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, invoice_attachments $invoice_attachments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\invoice_attachments  $invoice_attachments
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        invoice_attachments::findorFail($request->id)->delete();
        $path = public_path("Attachments/") . $request->invoice_number . "/" . $request->file_name;
        File::delete($path);
        return back();

    }

    public function viewFile($invoice_number, $filename) {
        $path = public_path("Attachments/$invoice_number/$filename");
        return response()->file($path);
    }

    public function downloadFile($invoice_number, $filename) {
        $path = public_path("Attachments/$invoice_number/$filename");
        return response()->download($path);
    }
}
