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

    <!---Internal Owl Carousel css-->
<link href="{{URL::asset('assets/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet">
<!---Internal  Multislider css-->
<link href="{{URL::asset('assets/plugins/multislider/multislider.css')}}" rel="stylesheet">
<!--- Select2 css -->
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
@endsection
@section('title')
    الأقسام
@stop

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">الاعدادات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                 الاقسام</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('Add') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    @if (session()->has('Edit'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('Edit') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    @if (session()->has('Delete'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('Delete') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    @if (session()->has('Error'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('Error') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    <!-- row -->
    <div class="row">

        <div class="container">

            <div class="card">
                <div class="card-header pb-0">
                    <div  class="col-sm-6 col-md-4 col-xl-3 mg-t-20">
						<a class="btn ripple btn-primary" data-target="#modaldemo8" data-toggle="modal" href="">اضافه منتج</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0 text-md-nowrap">
                            <thead>
                                @php
                                    $i = 0;
                                @endphp
                                <tr>
                                    <th>#</th>
                                    <th>product name</th>
                                    <th>section name</th>
                                    <th>description</th>
                                    <th>process</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($products as $product)
                                    <tr>
                                        <th>{{++$i}}</th>
                                        <td>{{$product->product_name}}</td>
                                        <td>{{$product->section->section_name}}</td>
                                        <td>{{$product->description}}</td>
                                        <td>

                                            <a  href="#editProduct"
                                                data-toggle="modal"
                                                class="btn btn-primary edit"
                                                data-id = "{{$product->id}}"
                                                data-name = "{{$product->product_name}}"
                                                data-secname = "{{$product->section->section_name}}"
                                                data-desc = "{{$product->description}}">Edit
                                            </a>

                                            <a href="#deleteProduct" class="btn btn-danger delete" data-toggle="modal" data-id = {{$product->id}}> Delete</a>

                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div><!-- bd -->
                </div><!-- bd -->
            </div>

        </div>





    </div>

    {{-- Start Add Products --}}

        <div class="modal" id="modaldemo8">
            <div class="modal-dialog" role="document">
                <div class="modal-content modal-content-demo">
                    <div class="modal-header">
                        <h6 class="modal-title">اضافه منتج</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route("products.store")}}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>اسم المنتج</label>
                                <input type="text" class="form-control" name="product_name" id="product_name">
                            </div>

                            <div class="form-group">
                                <label>القسم</label>
                                <select name="section_id" id="section_id" class="form-control">
                                    <option value="" selected disabled>حدد اسم القسم</option>
                                    @foreach ($sections as $section)

                                        <option value="{{$section->id}}"> {{$section->section_name}} </option>

                                    @endforeach

                                </select>
                            </div>

                            <div class="form-group">
                                <label>الوصف</label>
                                <textarea class = "form-control" name="description" id="description" cols="30" rows="10"></textarea>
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

    {{-- End Add Products --}}


    {{-- Start Edit Products --}}

        <div class="modal" id="editProduct">
            <div class="modal-dialog" role="document">
                <div class="modal-content modal-content-demo">
                    <div class="modal-header">
                        <h6 class="modal-title">تعديل منتج</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <form action="products/update" method="POST">
                            @csrf
                            @method("put")
                            <input type="hidden" name="id" id="edit_id">
                            <div class="form-group">
                                <label>اسم المنتج</label>
                                <input type="text" class="form-control" name="edit_product_name" id="edit_product_name">
                            </div>

                            <select name="section_id" id="edit_section_id" class="form-control">
                                @foreach ($sections as $section)

                                    <option id="edit_section_name" value="{{$section->id}}"> {{$section->section_name}} </option>

                                @endforeach

                            </select>

                            <div class="form-group">
                                <label>الوصف</label>
                                <textarea class = "form-control" name="edit_description" id="edit_description" cols="30" rows="10"></textarea>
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

    {{-- End Edit Products --}}

    {{-- Start Delete Products --}}

        <div class="modal" id="deleteProduct">
            <div class="modal-dialog" role="document">
                <div class="modal-content modal-content-demo">
                    <div class="modal-header">
                        <h6 class="modal-title">حذف المنتج</h6><button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <form action="products/destroy" method="POST">
                            @csrf
                            @method("delete")

                            <input type="hidden" name="id" id="delete_id">
                            <div class="form-group">
                                <label>هل انت متأكد من عمليه الحذف</label>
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
    {{-- End Delete Products --}}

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


    <!--Internal  Datepicker js -->
    <script src="{{URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js')}}"></script>
    <!-- Internal Select2 js-->
    <script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
    <!-- Internal Modal js-->
    <script src="{{URL::asset('assets/js/modal.js')}}"></script>


    <script>
    document.querySelectorAll(".edit").forEach((btn) => {
        btn.addEventListener("click", function () {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let secname = this.dataset.secname;
            let desc = this.dataset.desc;

            document.getElementById("edit_id").value = id;
            document.getElementById("edit_product_name").value = name;
            document.getElementById("edit_description").value = desc;

           let options = document.querySelectorAll("#edit_section_name");

            options.forEach((opt) => {
                if(opt.textContent.trim() == secname) {
                    opt.selected = true;
                }
            })


        })
    })


     document.querySelectorAll(".delete").forEach((btn) => {
        btn.addEventListener("click", function () {
            let id = this.dataset.id;

            document.getElementById("delete_id").value = id;
        })
    })
    </script>


@endsection
