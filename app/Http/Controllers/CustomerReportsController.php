<?php

namespace App\Http\Controllers;

use App\Models\invoice;
use App\Models\section;
use Illuminate\Http\Request;

class CustomerReportsController extends Controller
{
    public function index() {
        $sections = section::all();
        return view("reports.customer_reports", compact("sections"));

    }


    public function customer_reports(Request $request) {
        if($request->section && $request->from == "" && $request->to == "") {

            $invoices = invoice::where("section_id", $request->section)
            ->where("product", $request->product)->get();

            $sections = section::all();
            $select_section = $request->section;
            return view("reports.customer_reports", compact("invoices", "sections", "select_section"));
        } else {

            $from = date("Y-m-d", strtotime($request->from));
            $to = date("Y-m-d", strtotime($request->from));

            $invoices = invoice::whereBetween("invoice_date", [$from, $to])
                                ->where("section_id", $request->section)
                                ->where("product", $request->product)->get();

            $sections = section::all();
            $select_section = $request->section;


            return view("reports.customer_reports", compact("invoices", "sections", "select_section", "from", "to"));
        }
    }
}
