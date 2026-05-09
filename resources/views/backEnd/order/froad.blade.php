@extends('backEnd.layouts.master')
@section('title','Banner Category Create')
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
                    <a href="{{route('banner_category.index')}}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title"> Fraud Checker </h4>
            </div>
        </div>
    </div>       
    <!-- end page title --> 
   <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body" style="min-height:175px;">
                <form id='fraudForm' method="POST" class=row data-parsley-validate=""  enctype="multipart/form-data">
                    @csrf
                    <div class="col-sm-12">
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">Phone *</label>
                            <input type="text" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" id="name" required="">
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <!-- col-end -->
                   
                    <div>
                        <input type="submit" class="btn btn-success" value="Submit">
                    </div>
                </form>
                <div id="responseContainer" class="row gy-4 mt-2"></div>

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

<script>
    $('#fraudForm').on('submit', function(e) {
        e.preventDefault();
        let phone = $('#phone').val();
        $('#responseContainer').html('<div class="text-center">Loading...</div>');
        $.ajax({
            type: "GET",
            url: "{{ route('fraud.check') }}",
            data: { phone: phone },
            success: function(res) {
             if (res.success) {
                    const data = res.data.courierData;
                    let html = '';

                    // Show all courier info except "summary"
                    Object.entries(data).forEach(([key, val]) => {
                        if (key !== 'summary') {
                            html += `
                                <div class="col-md-4">
                                    <div class="card courier-card shadow">
                                        <div class="card-body">
                                            <div class=" align-items-center mb-3">
                                            <img src="${val.logo}" alt="${val.name}" class="me-3" style="height: 50px; width: 200px; object-fit: contain;">
                                                <h5 class="card-title mb-0">${val.name}</h5>
                                            </div>
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">Total Parcel: ${val.total_parcel}</li>
                                                <li class="list-group-item">Success: ${val.success_parcel}</li>
                                                <li class="list-group-item">Cancelled: ${val.cancelled_parcel}</li>
                                                <li class="list-group-item">Success Ratio: ${val.success_ratio}%</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                    });

                    // Summary
                    html += `
                        <div class="col-12 mt-4">
                            <h4>Summary</h4>
                            <div class="card bg-secondary text-white shadow">
                                <div class="card-body">
                                    <p>Total Parcel: ${data.summary.total_parcel}</p>
                                    <p>Success: ${data.summary.success_parcel}</p>
                                    <p>Cancelled: ${data.summary.cancelled_parcel}</p>
                                    <p>Success Ratio: ${data.summary.success_ratio}%</p>
                                </div>
                            </div>
                        </div>
                    `;

                    $('#responseContainer').html(html);
                } else {
                    $('#responseContainer').html(`<div class="alert alert-danger">Error: ${res.message || 'Unknown error'}</div>`);
                }
            },
            error: function(xhr) {

            }
        });
    });
</script>
@endsection