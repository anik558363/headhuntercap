@extends('backEnd.layouts.master')
@section('title','Banner Edit')
@section('css')
<link href="{{asset('backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('banners.index')}}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Banner Edit</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
   <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{route('banners.update')}}" method="POST" class=row data-parsley-validate=""  enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{$edit_data->id}}" name="id">
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="link" class="form-label">Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{$edit_data->title}}" id="title" >
                            @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Sub Title</label>-->
                    <!--        <input type="text" class="form-control @error('sub_title') is-invalid @enderror" name="sub_title" value="{{$edit_data->sub_title}}" id="sub_title" >-->
                    <!--        @error('sub_title')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="link" class="form-label">Main link *</label>
                            <input type="text" class="form-control @error('link') is-invalid @enderror" name="link" value="{{$edit_data->link}}" id="link" required="">
                            @error('link')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Description ( Optional )</label>-->
                    <!--        <input type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ $edit_data->description }}" id="description" >-->
                    <!--        @error('description')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Button One ( Optional )</label>-->
                    <!--        <input type="text" class="form-control @error('btn_one') is-invalid @enderror" name="btn_one" value="{{ $edit_data->btn_one }}" id="btn_one" >-->
                    <!--        @error('btn_one')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Button One Link ( Optional )</label>-->
                    <!--        <input type="text" class="form-control @error('btn_one_link') is-invalid @enderror" name="btn_one_link" value="{{ $edit_data->btn_one_link }}" id="btn_one_link" >-->
                    <!--        @error('btn_one_link')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Button Two ( Optional )</label>-->
                    <!--        <input type="text" class="form-control @error('btn_two') is-invalid @enderror" name="btn_two" value="{{ $edit_data->btn_two }}" id="btn_two" >-->
                    <!--        @error('btn_two')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Button Two Link ( Optional )</label>-->
                    <!--        <input type="text" class="form-control @error('btn_two_link') is-invalid @enderror" name="btn_two_link" value="{{ $edit_data->btn_two }}" id="btn_two_link" >-->
                    <!--        @error('btn_two_link')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    
                    <!--<div class="col-sm-12">-->
                    <!--    <div class="form-group mb-3">-->
                    <!--        <label for="link" class="form-label">Pattern ( Optional )</label>-->
                    <!--        <select name="pattern_id" id="pattern_id" class="form-control">-->
                    <!--            <option value="">Choose Pattern</option>-->
                    <!--            <option value="1" @if($edit_data->pattern_id=='1') selected @endif>Button Left</option>-->
                    <!--            <option value="2" @if($edit_data->pattern_id=='2') selected @endif>Button Right</option>-->
                    <!--            <option value="3" @if($edit_data->pattern_id=='3') selected @endif>Button Center</option>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!-- col-end -->
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="category_id" class="form-label">Banner Category</label>
                             <select class="form-control select2-multiple @error('link') is-invalid @enderror" name="category_id" data-toggle="select2"  data-placeholder="Choose ...">
                                <optgroup>
                                    <option value="">Select..</option>
                                    @foreach($categories as $value)
                                    <option  value="{{$value->id}}" @if($edit_data->category_id==$value->id)selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                            @error('category_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col end -->
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="image" class="form-label">Image *</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" value="{{ $edit_data->image }}"  id="image" >
                            <img src="{{public_asset($edit_data->image)}}" alt="" class="edit-image">
                            @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <!--<div class="col-sm-12 mb-3">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="image_two" class="form-label">Ads Banner Mobbile Image ( 750x750px )</label>-->
                    <!--        <input type="file" class="form-control @error('image_two') is-invalid @enderror" name="image_two" value="{{ $edit_data->image_two }}"  id="image_two" >-->
                    <!--        <img src="{{public_asset($edit_data->image_two)}}" alt="" class="edit-image">-->
                    <!--        @error('image_two')-->
                    <!--            <span class="invalid-feedback" role="alert">-->
                    <!--                <strong>{{ $message }}</strong>-->
                    <!--            </span>-->
                    <!--        @enderror-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    
                    <!-- col end -->
                    <div class="col-sm-12 mb-3">
                        <div class="form-group">
                            <label for="status" class="d-block">Status</label>
                            <label class="switch">
                              <input type="checkbox" value="1" name="status" @if($edit_data->status==1)checked @endif>
                              <span class="slider round"></span>
                            </label>
                            @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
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
@endsection
