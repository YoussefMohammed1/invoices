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
@section('title')
    تغيير حاله الدفع
@stop

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">الفواتير</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                     تغيير حاله الدفع</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')

    @if (session()->has('change'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('change') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- row -->
    <div class="row">

        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('invoices.update_status', $invoice->id) }}" method="post" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        @method("get")
                        {{-- 1 --}}

                        <div class="row">
                            <div class="col">
                                <label for="inputName" class="control-label">رقم الفاتورة</label>
                                <input type="text" class="form-control" id="inputName" name="invoice_number"
                                    value="{{$invoice->invoice_number}}" disabled>
                            </div>

                            <div class="col">
                                <label>تاريخ الفاتورة</label>
                                <input class="form-control fc-datepicker" name="invoice_date" placeholder="YYYY-MM-DD"
                                    type="text" value="{{$invoice->invoice_date}}" disabled>
                            </div>

                            <div class="col">
                                <label>تاريخ الاستحقاق</label>
                                <input class="form-control fc-datepicker" name="due_date" placeholder="YYYY-MM-DD"
                                    type="text" value="{{$invoice->due_date}}" disabled>
                            </div>

                        </div>

                        {{-- 2 --}}
                        <div class="row">
                            <div class="col">
                                <label for="inputName" class="control-label">القسم</label>
                                <select name="section" class="form-control" disabled>
                                    <option value="">{{$invoice->section->section_name}}</option>

                                </select>
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">المنتج</label>
                                <select id="product" name="product" class="form-control" disabled>
                                    <option value="">{{$invoice->product}}</option>
                                </select>
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">مبلغ التحصيل</label>
                                <input type="text" class="form-control" id="inputName" name="amount_collection"
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" value="{{$invoice->amount_collection}}" disabled>
                            </div>
                        </div>


                        {{-- 3 --}}

                        <div class="row">

                            <div class="col">
                                <label for="inputName" class="control-label">مبلغ العمولة</label>
                                <input type="text" class="form-control" id="Amount_Commission" name="amount_commission" title="يرجي ادخال مبلغ العمولة "
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                    value="{{$invoice->amount_commission}}" disabled>
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">الخصم</label>
                                <input type="text" class="form-control" id="Discount" name="discount"
                                    title="يرجي ادخال مبلغ الخصم "
                                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                                    value="{{$invoice->discount}}" disabled>
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">نسبة ضريبة القيمة المضافة</label>
                                <select name="rate_vat" id="Rate_VAT" class="form-control" onchange="myFunction()" disabled>
                                    <option value="">{{ $invoice->rate_vat }}</option>
                                </select>
                            </div>

                        </div>

                        {{-- 4 --}}

                        <div class="row">
                            <div class="col">
                                <label for="inputName" class="control-label">قيمة ضريبة القيمة المضافة</label>
                                <input type="text" class="form-control" id="Value_VAT" name="value_vat" disabled value="{{$invoice->value_vat}}">
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">الاجمالي شامل الضريبة</label>
                                <input type="text" class="form-control" id="Total" name="total" disabled value="{{$invoice->total}}">
                            </div>
                        </div>

                        {{-- 5 --}}
                        <div class="row">
                            <div class="col">
                                <label for="exampleTextarea">ملاحظات</label>
                                <textarea class="form-control" id="exampleTextarea" name="note" rows="3" disabled>{{$invoice->note}}</textarea>
                            </div>
                        </div><br>

                        {{-- 6 --}}

                        <div class="row">
                            <div class="col">
                                <label for="inputName" class="control-label"> حاله الدفع</label>
                                <select name="status_value" class="form-control" required>
                                    <option value="" selected>حدد حاله الدفع</option>
                                    <option value="1">مدفوعه</option>
                                    <option value="3">مدفوعه جزئيا</option>
                                </select>
                            </div>

                            <div class="col">
                                <label for="inputName" class="control-label">تاريخ الدفع</label>
                                <input class="form-control fc-datepicker" name="payment_date" placeholder="YYYY-MM-DD"
                                    type="text"  required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>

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

        let section = document.querySelector("select[name = 'section']");
        let product = document.querySelector("select[name = 'product']");



        section.onchange = function() {
            let section_id = section.value;
            if(section_id) {
                fetch(`products/${section_id}`)
                .then(response => response.json())
                .then(data => {
                    product.innerHTML = "";
                    for(let key in data) {
                        let option = document.createElement("option");
                        option.value = data[key];
                        option.innerHTML = data[key];
                        product.appendChild(option);

                    }
                })
            }
        }





    </script>


    <script>


        let Amount_Commission = parseFloat(document.getElementById("Amount_Commission").value); // مبلغ العموله
        let Discount = parseFloat(document.getElementById("Discount").value); // الخصم
        let Rate_VAT = parseFloat(document.getElementById("Rate_VAT").value); // نسبه ضريبه القيمه المضافه
        let amount_collection = parseFloat(document.querySelector("input[name = 'amount_collection']").value); // مبلغ التحصيل

        function myFunction() {

            let Amount_Commission = parseFloat(document.getElementById("Amount_Commission").value); // مبلغ العموله
            let Discount = parseFloat(document.getElementById("Discount").value); // الخصم
            let Rate_VAT = parseFloat(document.getElementById("Rate_VAT").value); // نسبه ضريبه القيمه المضافه
            let amount_collection = parseFloat(document.querySelector("input[name = 'amount_collection']").value);


            if(!amount_collection) {

                document.querySelector("#Rate_VAT option").selected = true;
                alert('يرجي ادخال مبلغ التحصيل ');

            } else if (!Amount_Commission) {

                document.querySelector("#Rate_VAT option").selected = true;
                alert('يرجي ادخال مبلغ العمولة ');

            } else {

                let result = (Amount_Commission - Discount) * Rate_VAT / 100;
                let total = (Amount_Commission - Discount) + result;
                document.getElementById("Value_VAT").value = parseFloat(result).toFixed(2);
                document.getElementById("Total").value = parseFloat(total).toFixed(2);

            }

        }


    </script>


@endsection
