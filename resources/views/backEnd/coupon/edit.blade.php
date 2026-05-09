@extends('backEnd.layouts.master')
@section('title','Coupon Create')
@section('css')
<link href="{{asset('backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('backEnd')}}/assets/css/switchery.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid">
    
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{route('coupon.index')}}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Coupon Create</h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{route('coupon.update',$edit_data->id)}}" method="POST" class=row data-parsley-validate=""  enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Coupon Code: *</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ $edit_data->code }}" id="code" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Discount Type: *</label>
                              <select class="form-control select2-multiple @error('discount_type') is-invalid @enderror" id="discount_type" value="{{ $edit_data->discount_type }}" name="discount_type" required>
                                <optgroup >
                                 <option value="percent">Percent</option>
                                 <option value="amount">Fixed Amount</option>
                                </optgroup>
                            </select>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                 </div>
                 
                 <div class="row">
                        <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Discount Amount/Percent %: *</label>
                            <input type="number" class="form-control @error('discount') is-invalid @enderror" name="discount" value="{{ $edit_data->discount }}" id="discount" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Use Limit Per User: *</label>
                            <input type="number" class="form-control @error('limit_per_user') is-invalid @enderror" name="limit_per_user" value="{{ $edit_data->limit_per_user }}" id="limit_per_user" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                 </div>
                    
                    
                     <div class="row">
                        <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Total Use Limit: *</label>
                            <input type="number" class="form-control @error('total_use_limit') is-invalid @enderror" name="total_use_limit" value="{{ $edit_data->total_use_limit }}" id="total_use_limit" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Expire Date: *</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" name="expire_date" value="{{ $edit_data->expire_date }}" id="expire_date" required="">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                 </div>
              <div class="row">
                       <div class="col-sm-6">
                        <div class="form-group mb-3">
                            <label for="package" class="form-label">Status:</label>
                              <select class="form-control select2-multiple "   name="status" >
                                <optgroup >
                                 <option value="1">Active</option>
                                 <option value="2">Paused</option>
                                  <option value="3">Inactive</option>
                                </optgroup>
                             </select>
                            
                        </div>
                </div> 
              </div>
               <div class="col-sm-12">
                    <div class="form-group mb-3">
                        <label for="package" class="form-label">Description: *</label>
                        <input type="text" class="form-control @error('date') is-invalid @enderror" name="description" value="{{ $edit_data->description }}" id="description" required="">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                    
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
<script src="{{asset('backEnd/')}}/assets/js/switchery.min.js"></script>
<script>
    $(document).ready(function(){
        var elem = document.querySelector('.js-switch');
        var init = new Switchery(elem);
    });
</script>
@endsection