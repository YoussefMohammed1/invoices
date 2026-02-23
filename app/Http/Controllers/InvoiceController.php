<?php

namespace App\Http\Controllers;

use App\Models\invoice;
use App\Models\invoice_attachments;
use App\Models\invoice_details;
use App\Models\section;
use App\models\User;
use App\Notifications\add_invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification ;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $invoices = invoice::all();
        return view("invoices.invoices", compact("invoices"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sections = section::all();
        return view("invoices.add_invoice", compact("sections"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        invoice::create([
            "invoice_number" => $request->invoice_number,
            "invoice_date" => date('Y-m-d', strtotime(str_replace('/', '-', $request->invoice_date))),
            "due_date" => date('Y-m-d', strtotime(str_replace('/', '-', $request->invoice_date))),
            "product" => $request->product,
            "section_id" => $request->section,
            "amount_collection" => $request->amount_collection,
            "amount_commission" => $request->amount_commission,
            "discount" => $request->discount,
            "rate_vat" => $request->rate_vat,
            "value_vat" => $request->value_vat,
            "total" => $request->total,
            "status" => "غير مدفوعه",
            "status_value" => 2,
            "note" => $request->note
        ]);

        $latestInvoice = invoice::latest()->first();
        if ($latestInvoice) {
            $invoice_id = $latestInvoice->id;
            invoice_details::create([

                "invoice_id" => $invoice_id,
                "invoice_number" => $request->invoice_number,
                "product" => $request->product,
                "section" => $request->section,
                "status" => "غير مدفوعه",
                "status_value" => 2,
                "note" => $request->note,
                "user" => Auth::user()->name
            ]);
        } else {
            $invoice_id = null;  // أو تعيين قيمة بديلة حسب الحالة
        }


        if($request->hasFile("pic")) {
            $invoice_id = invoice::latest()->first()->id;
            $file_name = $request->file("pic")->getClientOriginalName();
            $invoice_number = $request->invoice_number;

            invoice_attachments::create([
                "file_name" => $file_name,
                "invoice_number" => $invoice_number,
                "created_by" => Auth::user()->name,
                "invoice_id" => $invoice_id
            ]);

            $path = $request->file("pic")->storeAs($invoice_number, $file_name, "public_upload");

        }

        $invoice_id = invoice::latest()->first()->id;
        $user = User::where("roles_name", "like", "%Admin%")->get();
        $name = Auth()->user()->name;
        Notification::send($user, new add_invoice($invoice_id, $name));

        return redirect("/invoices");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $invoice = invoice::where("id", $id)->first();
        $sections = section::all();
        return view("invoices.edit_invoice", compact("invoice", "sections"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {

    }

    public function invoices_update($id, Request $request) {
        $invoice = invoice::findOrFail($id);
        $invoice->update([
            "invoice_number" =>$request->invoice_number,
            "invoice_date" => $request->invoice_date,
            "due_date" => $request->due_date,
            "product" => $request->product,
            "section_id" => $request->section,
            "amount_collection" => $request->amount_collection,
            "amount_commission" => $request->amount_commission,
            "discount" => $request->discount,
            "rate_vat" => $request->rate_vat,
            "value_vat" => $request->value_vat,
            "total" => $request->total,
            "note" => $request->note
        ]);

        session()->flash("edit", "تم تعديل البيانات بنجاح");
        return redirect("/invoices");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        invoice::findOrFail($request->id)->delete();
        session()->flash("delete", "تم نقل الفاتوره الي الارشيف بنجاح");
        return back();
    }


    public function force_delete_invoice($id) {

        $invoice = invoice::withTrashed()->findOrFail($id);
        $path = public_path("Attachments/" . $invoice->invoice_number);
        File::deleteDirectory($path);
        $invoice->forceDelete();
        session()->flash("delete", "تم حذف الفاتوره نهائبا");
        return redirect("/invoices");
    }

    public function getProducts($id) {
        $products = DB::table('products')->where("section_id", $id)->pluck("product_name", "id");
        return response()->json($products);
    }

    public function paid_invoices() {
        $paid = invoice::where("status_value", 1)->get();
        return view("invoices.paid_invoices", compact("paid"));

    }

    public function unpaid_invoices() {
        $unpaid = invoice::where("status_value", 2)->get();
        return view("invoices.unpaid_invoices", compact("unpaid"));
    }

    public function partial_paid_invoices() {
        $partial = invoice::where("status_value", 3)->get();
        return view("invoices.partial_paid_invoices", compact("partial"));
    }

    public function invoice_archieve() {

        $invoice = invoice::onlyTrashed()->get();
        return view("invoices.invoice_archieve", compact("invoice"));

    }

    public function restore_invoice($id) {

        invoice::withTrashed()->restore();
        session()->flash("restore", "تم استعاده الفاتوره من الأرشيف");
        return redirect("/invoices");

    }

    public function show_status($id) {
        $invoice = invoice::findorFail($id);
        $sections = section::all();
        return view("invoices.status_update", compact("invoice", "sections"));
    }

    public function update_status($id, Request $request) {

        $invoice = invoice::findorFail($id);
        $payment_date = Carbon::parse($request->payment_date)->format('Y-m-d');

        if($request->status_value == 1) {
            $invoice->update([
                "payment_date" => $payment_date,
                "status_value" => $request->status_value,
                "status" => "مدفوعه"
            ]);

            invoice_details::create([
                "invoice_number" => $invoice->invoice_number,
                "product" => $invoice->product,
                "section" => $invoice->section,
                "status" => "مدفوعه",
                "status_value" =>$request->status_value,
                "note" => $invoice->note,
                "payment_date" => $payment_date,
                "user" => Auth::user()->name,
                "invoice_id" => $id
            ]);
        } else {
            $invoice->update([
                "payment_date" => $payment_date,
                "status_value" => $request->status_value,
                "status" => "مدفوعه جزئيا"
            ]);

            invoice_details::create([
                "invoice_number" => $invoice->invoice_number,
                "product" => $invoice->product,
                "section" => $invoice->section,
                "status" => "مدفوعه جزئيا",
                "status_value" =>$request->status_value,
                "note" => $invoice->note,
                "payment_date" => $payment_date,
                "user" => Auth::user()->name,
                "invoice_id" => $id
            ]);
        }

        session()->flash("change", "تم تغيير حاله الدفع بنجاح");
        return redirect("/invoices");

    }

    public function print_invoice($id) {
        $invoice = invoice::findorFail($id);
        return view("invoices.print_invoice", compact("invoice"));
    }

    public function read($id) {

        $getID = DB::table("notifications")->where("notifiable_id", auth()->user()->id)->where("data->invoice_id", $id)->pluck("id");
        DB::table("notifications")->where("id", $getID)->update(["read_at" => now()]);

        return redirect()->route("invoices_details.show", $id);
    }

    public function mark_all_as_read() {
        $loginUser = User::findorFail(Auth::user()->id);
        foreach($loginUser->unreadNotifications as $not) {
            $not->markAsRead();
        }

        return redirect("/index");
    }

    public function AllNotification() {

        $loginUser = User::findorFail(Auth::user()->id);
        return response()->json($loginUser->unreadNotifications->count());

    }

}
