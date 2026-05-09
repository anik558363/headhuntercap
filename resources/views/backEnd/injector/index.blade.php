@extends('backEnd.layouts.master')
@section('title', 'Courier API')
@section('css')
    <style>
        .increment_btn,
        .remove_btn {
            margin-top: -17px;
            margin-bottom: 10px;
        }
    </style>
    <link href="{{ asset('backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backEnd') }}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet"
        type="text/css" />
    @endsection @section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="page-title"> Pixels Setting</h4>
                </div>
                
            </div>
        </div>
        <!-- end page title -->
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('injector.update') }}" method="POST" class="row" data-parsley-validate=""
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">

                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="code" class="form-label">API key *</label>
                                    <textarea
                                        class="form-control @error('code') is-invalid @enderror"
                                        name="code"
                                        id="code"
                                        required>{{ $data->code }}</textarea>
                                    @error('code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>


                                <div>
                                    <input type="submit" class="btn btn-success" value="Submit" />
                                </div>
                            </div> <!-- closing col-12 -->
                        </form>

                    </div>
                    <!-- end card-body-->
                </div>
                <!-- end card-->
            </div>
            <!-- end col-->
        </div>


    </div>
    @endsection @section('script')
    <script src="{{ asset('backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
    <script src="{{ asset('backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
    <!-- Plugins js -->
    <script src="{{ asset('backEnd/') }}/assets/libs//summernote/summernote-lite.min.js"></script>
    <script>
        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".btn-increment").click(function() {
                var html = $(".clone").html();
                $(".increment").after(html);
            });
            $("body").on("click", ".btn-danger", function() {
                $(this).parents(".control-group").remove();
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".increment_btn").click(function() {
                var html = $(".clone_price").html();
                $(".increment_price").after(html);
            });
            $("body").on("click", ".remove_btn", function() {
                $(this).parents(".increment_control").remove();
            });

            $(".select2").select2();
        });
    </script>
@endsection
