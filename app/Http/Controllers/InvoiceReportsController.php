<?php

namespace App\Http\Controllers;

use App\Models\invoice;
use Illuminate\Http\Request;

class InvoiceReportsController extends Controller
{
    public function index() {
        return view("reports.invoice_reports");
    }

    public function search_invoices(Request $request) {

        if($request->radio == 1) {

            if($request->invoice_type && $request->from == "" && $request->to == "") {

                $invoices = invoice::all()->where("status_value", $request->invoice_type);
                $type = $request->invoice_type;
                return view("reports.invoice_reports", compact("invoices", "type"));

            } else {

                $from = date('Y-m-d', strtotime($request->from));
                $to = date('Y-m-d', strtotime($request->to));
                $type = $request->invoice_type;

                $invoices = invoice::whereBetween("invoice_date", [$from, $to])->where("status_value", $request->invoice_type)->get();
                return view("reports.invoice_reports", compact("invoices", "type", "from", "to"));


            }

        } else {
            $invoices = invoice::where("invoice_number", $request->invoice_number)->get();
            $num = $request->invoice_number;
            return view("reports.invoice_reports", compact("invoices", "num"));
        }



    }
}
