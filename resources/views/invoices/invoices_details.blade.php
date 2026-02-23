@extends('layouts.master')
@section('css')
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">قائمه الفواتير</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تفاصيل الفاتورة</span>
						</div>
					</div>

				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
				<!-- row -->
				<div class="row">

					<div class="col-xl-12">
						<!-- div -->
						<div class="card mg-b-20" id="tabs-style2">
							<div class="card-body">

								<div class="text-wrap">
									<div class="example">
										<div class="panel panel-primary tabs-style-2">
											<div class=" tab-menu-heading">
												<div class="tabs-menu1">
													<!-- Tabs -->
													<ul class="nav panel-tabs main-nav-line">
														<li><a href="#tab4" class="nav-link active" data-toggle="tab">معلومات الفاتوره</a></li>
														<li><a href="#tab5" class="nav-link" data-toggle="tab">حالات الدفع</a></li>
														<li><a href="#tab6" class="nav-link" data-toggle="tab">المرفقات</a></li>
													</ul>
												</div>
											</div>
											<div class="panel-body tabs-menu-body main-content-body-right border">
												<div class="tab-content">
													<div class="tab-pane active" id="tab4">


                                                        <div class="card-body">
                                                            <div class="table-responsive table-striped">
                                                                <table id="example1" class="table key-buttons text-md-nowrap">
                                                                    <thead class="text-center">
                                                                        <tr>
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
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="text-center">


                                                                        <tr>

                                                                            <th>{{$invoices->invoice_number}} </th>
                                                                            <th>{{$invoices->invoice_date}}</th>
                                                                            <th>{{$invoices->due_date}}</th>
                                                                            <th>{{$invoices->product}}</th>
                                                                            <th>{{$invoices->section->section_name}}</th>
                                                                            <th>{{$invoices->discount}}</th>
                                                                            <th>{{$invoices->rate_vat}}</th>
                                                                            <th>{{$invoices->value_vat}}</th>
                                                                            <th>{{$invoices->total}}</th>
                                                                            @if ($invoices->status_value == 1)
                                                                                <th class="badge-success">{{$invoices->status}}</th>
                                                                            @elseif($invoices->status_value == 2)
                                                                                <th class="badge-danger">{{$invoices->status}}</th>
                                                                            @else
                                                                                <th class="badge-warning">{{$invoices->status}}</th>
                                                                            @endif
                                                                            <th>{{$invoices->note}}</th>


                                                                        </tr>




                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>


                                                    </div>
													<div class="tab-pane" id="tab5">


                                                        <div class="card-body">
                                                            <div class="table-responsive table-striped">
                                                                <table id="example1" class="table key-buttons text-md-nowrap">
                                                                    <thead class="text-center">
                                                                        <tr>
                                                                            <th class="border-bottom-0">#</th>
                                                                            <th class="border-bottom-0">رقم الفاتوره</th>

                                                                            <th class="border-bottom-0">المنتج</th>
                                                                            <th class="border-bottom-0">القسم</th>

                                                                            <th class="border-bottom-0">الحاله</th>
                                                                            <th class="border-bottom-0">تاريخ الدفع</th>

                                                                            <th class="border-bottom-0">الملاحظات</th>

                                                                            <th class="border-bottom-0">تاريخ الاضافه</th>
                                                                            <th class="border-bottom-0">المستخدم</th>

                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="text-center">

                                                                        @php
                                                                            $i = 1;
                                                                        @endphp

                                                                        @foreach ($details as $detail)

                                                                            <tr>
                                                                                    <th>@php
                                                                                        echo $i++;
                                                                                    @endphp</th>

                                                                                    <th>{{ $detail->invoice_number }}</th>
                                                                                    <th>{{ $detail->product }}</th>
                                                                                    <th>{{ $invoices->section->section_name }}</th>
                                                                                    @if ($detail->status_value == 1)
                                                                                        <th class="badge-success">{{$detail->status}}</th>
                                                                                    @elseif($detail->status_value == 2)
                                                                                        <th class="badge-danger">{{$detail->status}}</th>
                                                                                    @else
                                                                                        <th class="badge-warning">{{$detail->status}}</th>
                                                                                    @endif
                                                                                    <th>{{ $detail->payment_date }}</th>
                                                                                    <th>{{ $detail->note }}</th>
                                                                                    <th>{{ $detail->created_at }}</th>
                                                                                    <th>{{ $detail->user}}</th>
                                                                            </tr>




                                                                        @endforeach




                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                    </div>
													<div class="tab-pane" id="tab6">

                                                        <div class="card-body">
                                                            <div class="table-responsive table-striped">

                                                                <form action="{{ route('invoices_attachments.store') }}" class="mb-3" method="post" enctype="multipart/form-data" autocomplete="off">
                                                                    @csrf
                                                                    <h5>اضافة مرفقات</h5>
                                                                    <input type="hidden" name="invoice_number" value = "{{$invoices->invoice_number}}">
                                                                    <input type="hidden" name="invoice_id" value = "{{$invoices->id}}">
                                                                    <input type="file" name="pic" class="form-control mb-2" accept=".pdf,.jpg, image/jpeg" required>
                                                                    <button type="submit" class="btn btn-primary">تأكيد</button>
                                                                </form>


                                                                <table id="example1" class="table key-buttons text-md-nowrap">
                                                                    <thead class="text-center">
                                                                        <tr>
                                                                            <th class="border-bottom-0">#</th>
                                                                            <th class="border-bottom-0">اسم الملف</th>
                                                                            <th class="border-bottom-0">قام بالاضافه</th>
                                                                            <th class="border-bottom-0">تاريخ الاضافه</th>
                                                                            <th class="border-bottom-0">العمليات</th>

                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="text-center">

                                                                        @php
                                                                            $i = 1;
                                                                        @endphp

                                                                        @foreach ($attachments as $attachment)

                                                                            <tr>

                                                                                <th>
                                                                                    @php
                                                                                        echo $i;
                                                                                    @endphp
                                                                                </th>
                                                                                <th>{{$attachment->file_name}}</th>
                                                                                <th>{{$attachment->created_by}}</th>
                                                                                <th>{{$attachment->created_at}}</th>
                                                                                <td>

                                                                                    <a class="btn btn-outline-success btn-sm"
                                                                                        href="{{ url('view_file') }}/{{ $invoices->invoice_number }}/{{ $attachment->file_name }}"
                                                                                        role="button"><i class="fas fa-eye"></i>&nbsp;
                                                                                        عرض</a>

                                                                                    <a class="btn btn-outline-info btn-sm"
                                                                                        href="{{ url('download') }}/{{ $invoices->invoice_number }}/{{ $attachment->file_name }}"
                                                                                        role="button"><i
                                                                                            class="fas fa-download"></i>&nbsp;
                                                                                        تحميل</a>


                                                                                        <button class="btn btn-outline-danger btn-sm delete_file"
                                                                                            data-toggle="modal"
                                                                                            data-file_name="{{ $attachment->file_name }}"
                                                                                            data-invoice_number="{{ $attachment->invoice_number }}"
                                                                                            data-id_file="{{ $attachment->id }}"
                                                                                            data-target="#delete_file">حذف
                                                                                        </button>


                                                                                        <div class="modal" id="delete_file">
                                                                                            <div class="modal-dialog" role="document">
                                                                                                <div class="modal-content modal-content-demo">
                                                                                                    <div class="modal-header">
                                                                                                        <h6 class="modal-title"> حذف المرفق</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                                                                                                    </div>
                                                                                                    <div class="modal-body">
                                                                                                        <form action="{{ route("invoices_attachments.destroy", $invoices->id) }}" method="POST">

                                                                                                            @csrf
                                                                                                            @method("delete")

                                                                                                            <input type="hidden" name="id" id="delete_id">
                                                                                                            <input type="hidden" name="delete_invoice_number" id="delete_invoice_number">
                                                                                                            <div class="form-group">
                                                                                                                <label>هل انت متأكد من عمليه الحذف</label>
                                                                                                                <input type="text" class="form-control" name="file_name" id="delete_file">
                                                                                                            </div>

                                                                                                            <div class="modal-footer">
                                                                                                                <button class="btn ripple btn-danger" type="submit">تأكيد</button>
                                                                                                                <button class="btn ripple btn-secondary" data-dismiss="modal" type="button">Close</button>
                                                                                                            </div>
                                                                                                        </form>

                                                                                                    </div>

                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                </td>

                                                                            </tr>


                                                                        @endforeach






                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>


                                                    </div>
												</div>
											</div>
										</div>
									</div>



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

<script>
    document.querySelectorAll(".delete_file").forEach((del) => {
        del.addEventListener("click", function() {
            let file_name = this.dataset.file_name;
            let id = this.dataset.id_file;
            let invoice_number = this.dataset.invoice_number
            document.querySelector("input#delete_id").value = id;
            document.querySelector("input#delete_file").value = file_name;
            document.querySelector("input#delete_invoice_number").value = invoice_number;
        })
    })
</script>
@endsection
