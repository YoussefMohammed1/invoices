@extends('layouts.master')
@section('css')
@endsection

@section('title', "الفواتير المدفوعه جزئيا")

@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">قائمه الفواتبر</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ الفواتبر المدفوعه جزئيا</span>
						</div>
					</div>

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row">



                    @if(count($partial) != 0)

                        <!--div-->
                        <div class="col-xl-12">
                            <div class="card mg-b-20">

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="example1" class="table key-buttons text-md-nowrap">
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

                                                @foreach ($partial as $invoice)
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
                                                                    {{-- <a class="dropdown-item" href="{{route("invoices.show_status", $invoice->id)}}">تغيير حاله الدفع</a>
                                                                    <a class="dropdown-item" href="{{route("invoices.print_invoice", $invoice->id)}}">طباعه الفاتورة</a> --}}


                                                                </div>
                                                            </div>
                                                        </th>





                                                    </tr>
                                                @endforeach


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/div-->

                    @else

                        <div class="container">
                            <div class="alert alert-danger" style="font-size: 25px">لا يوجد فواتير لعرضها</div>
                        </div>


                    @endif



                    <div class="modal" id="archieve_invoice">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content modal-content-demo">
                                <div class="modal-header">
                                    <h6 class="modal-title">  نقل الي الارشبف</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <form action="invoices/delete_invoice" method="POST">

                                        @csrf
                                        @method("delete")

                                        <input type="hidden" name="id" id="archieve_id">
                                        <div class="form-group">
                                            <label>هل انت متأكد من عمليه النقل</label>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn ripple btn-success" type="submit">تأكيد</button>
                                            <button class="btn ripple btn-secondary" data-dismiss="modal" type="button">Close</button>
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
@endsection
