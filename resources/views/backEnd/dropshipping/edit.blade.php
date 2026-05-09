@extends('backEnd.layouts.master')
@section('title', 'Product Edit')

@section('css')
<style>
    .increment_btn,
    .remove_btn,
    .btn-warning {
        margin-top: -17px;
        margin-bottom: 10px;
    }
</style>
<link href="{{ asset('backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{ asset('backEnd') }}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('dropshipping.index') }}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Product Edit</h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    {{-- ✅ update route তোমার প্রজেক্টে যেটা আছে সেটাই বসাবে --}}
                    <form action="{{ route('dropshipping.update', $edit_data->id) }}" method="POST"
                        class="row" enctype="multipart/form-data" id="product-edit-form">
                        @csrf

                        <input type="hidden" value="{{ $edit_data->id }}" name="id" />
                          <input type="hidden" value="{{ $edit_data->product_type }}" name="product_type" />
                        

                        {{-- Name --}}
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Product Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" id="name" value="{{ old('name', $edit_data->name) }}" readonly required>
                                @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        {{-- SKU --}}
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label class="form-label">SKU</label>
                                <input type="text" class="form-control" name="sku" id="sku"
                                    value="{{ old('sku', $edit_data->sku) }}" readonly>
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Categories *</label>
                                <select class="form-control select2 @error('category_id') is-invalid @enderror"
                                    name="category_id" id="category_id" required>
                                    <option value="">Select..</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $edit_data->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        {{-- Subcategory --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">SubCategories (Optional)</label>
                                <select class="form-control select2" id="subcategory_id" name="subcategory_id">
                                    <option value="">Select..</option>
                                    @foreach($subcategory as $sub)
                                        <option value="{{ $sub->id }}"
                                            {{ old('subcategory_id', $edit_data->subcategory_id) == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->subcategoryName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                        {{-- Brand --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Brands (Optional)</label>
                                <select class="form-control select2" name="brand_id">
                                    <option value="">Select..</option>
                                    @foreach ($brands as $value)
                                        <option value="{{ $value->id }}"
                                            {{ old('brand_id', $edit_data->brand_id) == $value->id ? 'selected' : '' }}>
                                            {{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                         <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="purchase_price" class="form-label">Wholesale Price *</label>
                                <input type="text" class="form-control @error('purchase_price') is-invalid @enderror"
                                    name="purchase_price" value="{{ $edit_data->purchase_price }}" id="purchase_price"
                                    readonly />
                                @error('purchase_price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        {{-- Old Price --}}
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Regular Price</label>
                                <input type="number" class="form-control" name="old_price" id="old_price"
                                    value="{{ old('old_price', $edit_data->old_price) }}">
                            </div>
                        </div>



                        {{-- New Price --}}
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Sale Price *</label>
                                <input type="number" class="form-control" name="new_price" id="new_price"
                                    value="{{ old('new_price', $edit_data->new_price) }}" >
                            </div>
                        </div>

                        {{-- Stock --}}
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Stock *</label>
                                <input type="number" class="form-control" name="stock" id="stock"
                                    value="{{ old('stock', $edit_data->stock) }}" readonly required>
                            </div>
                        </div>

                        {{-- Size --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Size (Option)</label>
                                <select class="form-control select2" name="proSize[]" multiple="multiple">
                                    @foreach ($totalsizes as $size)
                                        <option value="{{ $size->id }}"
                                            {{ $selectsizes->where('size_id', $size->id)->count() ? 'selected' : '' }}>
                                            {{ $size->sizeName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Color --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Color (Optional)</label>
                                <select class="form-control select2" name="proColor[]" multiple="multiple">
                                    @foreach ($totalcolors as $color)
                                        <option value="{{ $color->id }}"
                                            {{ $selectcolors->where('color_id', $color->id)->count() ? 'selected' : '' }}>
                                            {{ $color->colorName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Unit --}}
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Product Unit</label>
                                <input type="text" class="form-control" name="pro_unit" id="pro_unit"
                                    value="{{ old('pro_unit', $edit_data->pro_unit) }}" readonly>
                            </div>
                        </div>

                        {{-- ✅ Existing Images (remove option) --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Existing Images</label>
                            @if($edit_data->images && $edit_data->images->count())
                                @foreach($edit_data->images as $img)
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" value="{{ $img->image }}" readonly>
                                        <!--<div class="input-group-text">-->
                                        <!--    <label class="mb-0">-->
                                        <!--        <input type="checkbox" name="remove_images[]" value="{{ $img->id }}">-->
                                        <!--        Remove-->
                                        <!--    </label>-->
                                        <!--</div>-->
                                    </div>
                                @endforeach
                            @else
                                <div class="text-muted">No images found.</div>
                            @endif
                        </div>

                        {{-- ✅ Add New Image Path --}}
                        <!--<div class="col-md-4 mb-3">-->
                        <!--    <label class="form-label">Add New Image Path</label>-->
                        <!--    <div class="clone hide" style="display:none;">-->
                        <!--        <div class="control-group input-group mt-2">-->
                        <!--            <input type="text" name="image[]" class="form-control" readonly />-->
                        <!--            <div class="input-group-btn">-->
                        <!--                <button class="btn btn-danger btn-remove" type="button">-->
                        <!--                    <i class="fa fa-trash"></i>-->
                        <!--                </button>-->
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->

                        <!--    <div class="input-group control-group increment">-->
                        <!--        <input type="text" name="image[]" class="form-control" readonly />-->
                        <!--        <div class="input-group-btn">-->
                        <!--            <button class="btn btn-success btn-increment" type="button">-->
                        <!--                <i class="fa fa-plus"></i>-->
                        <!--            </button>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->

                        {{-- Video --}}
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Product Video</label>
                                <input type="text" class="form-control" name="pro_video" id="pro_video"
                                    value="{{ old('pro_video', $edit_data->pro_video) }}" readonly>
                            </div>
                        </div>

                        {{-- Short Description --}}
                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" rows="3" class="form-control summernote" id="short_description">
{!! old('short_description', $edit_data->short_description) !!}
                                </textarea>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="6" class="summernote form-control">
{!! old('description', $edit_data->description) !!}
                                </textarea>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label class="d-block">Status</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" name="status"
                                        {{ old('status', $edit_data->status) ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        {{-- Hot Deals --}}
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label class="d-block">Hot Deals</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" name="topsale"
                                        {{ old('topsale', $edit_data->topsale) ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        {{-- Featured --}}
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label class="d-block">Featured Products</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" name="feature_product"
                                        {{ old('feature_product', $edit_data->feature_product) ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <input type="submit" class="btn btn-success mb-1" value="Update" />
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{ asset('backEnd/') }}/assets/libs//summernote/summernote-lite.min.js"></script>

<script>
    $(document).ready(function () {
        $('.select2').select2();

        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
        });

        // add new image row
        $(".btn-increment").click(function() {
            let newInput = $(".clone").html();
            $(".increment").append(newInput);
        });

        // remove new image row
        $(document).on("click", ".btn-remove", function() {
            $(this).closest(".control-group").remove();
        });

        // category -> subcategory ajax (same as create)
        $("#category_id").on("change", function() {
            var ajaxId = $(this).val();
            if (ajaxId) {
                $.ajax({
                    type: "GET",
                    url: "{{ url('ajax-product-subcategory') }}?category_id=" + ajaxId,
                    success: function(res) {
                        if (res) {
                            $("#subcategory_id").empty().append('<option value="">Select..</option>');
                            $.each(res, function(key, value) {
                                $("#subcategory_id").append('<option value="' + key + '">' + value + "</option>");
                            });
                        } else {
                            $("#subcategory_id").empty();
                        }
                    }
                });
            } else {
                $("#subcategory_id").empty();
            }
        });

        // subcategory -> childcategory ajax
        $("#subcategory_id").on("change", function() {
            var ajaxId = $(this).val();
            if (ajaxId) {
                $.ajax({
                    type: "GET",
                    url: "{{ url('ajax-product-childcategory') }}?subcategory_id=" + ajaxId,
                    success: function(res) {
                        if (res) {
                            $("#childcategory_id").empty().append('<option value="">Select..</option>');
                            $.each(res, function(key, value) {
                                $("#childcategory_id").append('<option value="' + key + '">' + value + "</option>");
                            });
                        } else {
                            $("#childcategory_id").empty();
                        }
                    }
                });
            } else {
                $("#childcategory_id").empty();
            }
        });

    });
</script>
@endsection
