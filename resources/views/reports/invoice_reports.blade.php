@extends('layouts.master')
@section('css')

    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <!---Internal Fileupload css-->
    <link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css') }}" rel="stylesheet" type="text/css" />
    <!---Internal Fancy uploader css-->
    <link href="{{ URL::asset('assets/plugins/fancyuploder/fancy_fileupload.css') }}" rel="stylesheet" />
    <!--Internal Sumoselect css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/sumoselect/sumoselect-rtl.css') }}">
    <!--Internal  TelephoneInput css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/telephoneinput/telephoneinput-rtl.css') }}">
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">Pages</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Empty</span>
						</div>
					</div>

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row">

                    <!--div-->
                    <div class="col-xl-12">
                            <div class="card mg-b-20">

                                <div class="card-body">

                                    <form action="{{route("search_invoices")}}" method="POST">
                                        @csrf
                                        <div class="head">
                                            <div class="col-lg-3">
                                                <label class="rdiobox">
                                                    <input checked name="radio" type="radio" value="1" data-type="invoice_type"> <span>بحث بنوع
                                                        الفاتورة</span>
                                                </label>
                                            </div>
                                            <div class="col-lg-3">
                                                <label class="rdiobox">
                                                    <input name="radio" type="radio" value="2" data-type="invoice_number"> <span>بحث برقم
                                                        الفاتورة</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="row mt-4 invoice_type">
                                            <div class="col">
                                                <label for="inputName" class="control-label">تحديد نوع الفاتوره </label>

                                                <select name="invoice_type" class="form-control">
                                                    <option value="">حدد نوع الفاتورة</option>
                                                    <option @if (isset($type) && $type == 1) selected @endif value="1">الفواتير المدفوعه</option>
                                                    <option @if (isset($type) && $type == 2) selected @endif value="2">الفواتير الغير المدفوعه</option>
                                                    <option @if (isset($type) && $type == 3) selected @endif value="3"> الفواتير المدفوعة جزئيا</option>

                                                </select>
                                            </div>

                                            <div class="col">
                                                <label>من تاريخ </label>
                                                <input class="form-control fc-datepicker" name="from" placeholder="YYYY-MM-DD"
                                                    type="text" @if (isset($from)) value="{{$from}}" @endif>
                                            </div>

                                            <div class="col">
                                                <label>الي تاريخ </label>
                                                <input class="form-control fc-datepicker" name="to" placeholder="YYYY-MM-DD"
                                                    type="text" @if (isset($to)) value="{{$to}}" @endif>
                                            </div>

                                        </div>

                                        <div class="row mt-4 invoice_number" style="display: none">
                                            <div class="col-md-4">
                                                <label for="inputName" class="control-label">بحث برقم الفاتوره </label>
                                                <input type="text" class="form-control" id="inputName" name="invoice_number"
                                                    title="يرجي ادخال رقم الفاتورة" required @if (isset($num)) value="{{$num}}" @endif>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3">بحث</button>
                                    </form>

                                </div>


                                @if (isset($invoices))

                                    <div class="table-responsive">
                                        <table id="example1" class="table key-buttons text-md-nowrap">

                                            @if (count($invoices) > 0)
                                            <thead>
                                                <tr>
                                                    <th class="border-bottom-0">#</th>
                                                    <th class="border-bottom-0">رقم الفاتوره</th>
                                                    <th class="border-bottom-0">ناريخ الفاتوره</th>
                                                    <th class="border-bottom-0">تاريخ الاستحقاق</th>
                                                    <th class="border-bottom-0">المنتج</th>
                                                    <th class="border-bottom-0">القسم</th>
                                                    <th class="border-bottom-0">الخصم</th>
                                                    <th class="border-bottom-0">نسبه الضريبه</th>
                                                    <th class="border-bottom-0">قيمه الضريبه</th>
                                                    <th class="border-bottom-0">الاجمالي</th>
                                                    <th class="border-bottom-0">الحاله</th>
                                                    <th class="border-bottom-0">الملاحظات</th>
                                                    <th class="border-bottom-0">العمليات</th>
                                                </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                    @php
                                                        $i =1;
                                                    @endphp

                                                    @foreach ($invoices as $invoice)
                                                        <tr>
                                                            <th>@php
                                                                echo $i++;
                                                            @endphp</th>
                                                            <th>{{$invoice->invoice_number}} </th>
                                                            <th>{{$invoice->invoice_date}}</th>
                                                            <th>{{$invoice->due_date}}</th>
                                                            <th>{{$invoice->product}}</th>
                                                            <th><a href = {{route("invoices_details.show", $invoice->id)}}>{{$invoice->section->section_name}}</a></th>
                                                            <th>{{$invoice->discount}}</th>
                                                            <th>{{$invoice->rate_vat}}</th>
                                                            <th>{{$invoice->value_vat}}</th>
                                                            <th>{{$invoice->total}}</th>
                                                            @if ($invoice->status_value == 1)
                                                                <th class="text-success">{{$invoice->status}}</th>
                                                            @elseif($invoice->status_value == 2)
                                                                <th class="text-danger">{{$invoice->status}}</th>
                                                            @else
                                                                <th class="text-warning">{{$invoice->status}}</th>
                                                            @endif
                                                            <th>{{$invoice->note}}</th>

                                                            <th>
                                                                <div class="dropdown">
                                                                    <button aria-expanded="false" aria-haspopup="true" class="btn ripple btn-primary"
                                                                    data-toggle="dropdown" id="dropdownMenuButton" type="button">العمليات <i class="fas fa-caret-down ml-1"></i></button>
                                                                    <div  class="dropdown-menu tx-13">
                                                                        <a class="dropdown-item" href="{{route("invoices.edit", $invoice->id)}}">تعديل الفاتوره</a>
                                                                        <a class="dropdown-item invoice_archieve"
                                                                            href="#archieve_invoice"
                                                                            data-toggle="modal"
                                                                            data-id="{{$invoice->id}}">نفل الي الارشيف
                                                                        </a>
                                                                        <a class="dropdown-item" href="{{route("invoices.force_delete_invoice", $invoice->id)}}">حذف الفاتوره نهائيا</a>
                                                                        <a class="dropdown-item" href="{{route("invoices.show_status", $invoice->id)}}">تغيير حاله الدفع</a>
                                                                        <a class="dropdown-item" href="{{route("invoices.print_invoice", $invoice->id)}}">طباعه الفاتورة</a>




                                                                    </div>
                                                                </div>
                                                            </th>





                                                        </tr>
                                                    @endforeach


                                                </tbody>

                                            @endif

                                        </table>
                                    </div>

                                @endif




                            </div>
                        </div>
                        <!--/div-->

                    </div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')

    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!--Internal Fileuploads js-->
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
    <!--Internal Fancy uploader js-->
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.ui.widget.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.iframe-transport.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/fancy-uploader.js') }}"></script>
    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('assets/js/advanced-form-elements.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <!--Internal Sumoselect js-->
    <script src="{{ URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
    <!--Internal  Datepicker js -->
    <script src="{{ URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{ URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js') }}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{ URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js') }}"></script>
    <!-- Internal form-elements js -->
    <script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>


    <script>
        let invoice_type = document.querySelector(".invoice_type");
        let invoice_number = document.querySelector(".invoice_number");

            document.querySelectorAll(".head input").forEach((btn) => {
                btn.addEventListener("click", function() {

                    if(this.dataset.type == "invoice_type") {
                        invoice_type.style.display = "flex";
                        invoice_number.style.display = "none"

                        invoice_number.querySelectorAll("input, select").forEach(el => el.disabled = true);
                        invoice_type.querySelectorAll("input, select").forEach(el => el.disabled = false);

                    } else {

                        invoice_type.style.display = "none";
                        invoice_number.style.display = "block";


                        invoice_number.querySelectorAll("input, select").forEach(el => el.disabled = false);
                        invoice_type.querySelectorAll("input, select").forEach(el => el.disabled = true);
                    }


                })
            })

        invoice_number.querySelectorAll("input", "select").forEach(inp => inp.disabled = true)


    </script>


@endsection
