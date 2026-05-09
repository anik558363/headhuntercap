@extends('backEnd.layouts.master')
@section('title','General Setting Update')
@section('css')
<link href="{{asset('backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('backEnd')}}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('settings.index')}}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">General Setting Update</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{route('settings.update')}}" method="POST" class=row data-parsley-validate=""  enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$edit_data->id}}">
                    <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $edit_data->name}}" id="name" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="white_logo" class="form-label">White Logo *</label>
                            <input type="file" class="form-control @error('white_logo') is-invalid @enderror" name="white_logo" value="{{ old('white_logo') }}"  id="white_logo" >
                            <img src="{{public_asset($edit_data->white_logo)}}" class="edit-image" alt="">
                            @error('white_logo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="dark_logo" class="form-label">Dark Logo *</label>
                            <input type="file" class="form-control @error('dark_logo') is-invalid @enderror" name="dark_logo" value="{{ old('dark_logo') }}"  id="dark_logo" >
                            <img src="{{public_asset($edit_data->dark_logo)}}" class="edit-image" alt="">
                            @error('dark_logo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->
                    
                    <div class="col-sm-6 mb-3">
                        <div class="form-group">
                            <label for="favicon" class="form-label">Favicon Logo *</label>
                            <input type="file" class="form-control @error('favicon') is-invalid @enderror" name="favicon" value="{{ old('favicon') }}"  id="favicon" >
                            <img src="{{public_asset($edit_data->favicon)}}" class="edit-image" alt="">
                            @error('favicon')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
 <!-- col-end -->
                   <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="messenger" class="form-label">Messenger Link</label>
                            <input type="url" class="form-control @error('messenger') is-invalid @enderror" name="messenger" value="{{ $edit_data->messenger }}"  id="messenger" >
                            @error('messenger')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    
                     <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="fb_link" class="form-label">Facebook Page</label>
                            <input type="url" class="form-control @error('fb_link') is-invalid @enderror" name="fb_link" value="{{ $edit_data->fb_link }}"  id="fb_link" >
                            @error('fb_link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ fb_link }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>  
                    
                    
                  <div class="col-sm-6">
    <div class="form-group mb-3">
        <label for="header_bg_color" class="form-label">Header Background Color</label>
        <input type="color"
               class="form-control @error('header_bg_color') is-invalid @enderror"
               name="header_bg_color"
               id="header_bg_color"
               value="{{ old('header_bg_color', $edit_data->header_bg_color) }}">
        @error('header_bg_color')
            <span class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="col-sm-6">
    <div class="form-group mb-3">
        <label for="button_bg_color" class="form-label">Button Background Color</label>
        <input type="color"
               class="form-control @error('button_bg_color') is-invalid @enderror"
               name="button_bg_color"
               id="button_bg_color"
               value="{{ old('button_bg_color', $edit_data->button_bg_color) }}">
        @error('button_bg_color')
            <span class="invalid-feedback">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

                    
                    
                  
                    
                    <!--col end -->
                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label for="description" class="form-label">Marquee Text</label>
                                <textarea name="description" rows="6"
                                    class="summernote form-control @error('description') is-invalid @enderror">{{ $edit_data->description }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        
                     <!--col end -->
                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label for="order_success_text" class="form-label">Order Success Text</label>
                                <textarea name="order_success_text" rows="6"
                                    class="summernote form-control @error('order_success_text') is-invalid @enderror">{{ $edit_data->order_success_text }}</textarea>
                                @error('order_success_text')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        
                    
                    <!--<div class="col-sm-6 mb-3">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="status" class="d-block">Status</label>-->
                    <!--        <label class="switch">-->
                    <!--          <input type="checkbox" value="1" name="status" @if($edit_data->status==1)checked @endif>-->
                    <!--          <span class="slider round"></span>-->
                    <!--        </label>-->
                    <!--        @error('status')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- col end -->
                    <div>
                        <input type="submit" class="btn btn-success" value="Submit">
                    </div>

                </form>

            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->
   </div>
</div>
@endsection


@section('script')
<script src="{{asset('backEnd/')}}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{asset('backEnd/')}}/assets/js/pages/form-validation.init.js"></script>
<script src="{{asset('backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('backEnd/')}}/assets/js/pages/form-advanced.init.js"></script>
<!-- Plugins js -->
<script src="{{asset('backEnd/')}}/assets/libs//summernote/summernote-lite.min.js"></script>
<script>
    $(".summernote").summernote({
        placeholder: "Enter Your Text Here",
    });
</script>
@endsection