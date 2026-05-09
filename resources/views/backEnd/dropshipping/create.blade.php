@extends('backEnd.layouts.master') @section('title', 'Product Create') @section('css')
<style>
    .increment_btn,
    .remove_btn,
    .btn-warning {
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
                <div class="page-title-right">
                    <a href="{{ route('dropshipping.index') }}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Product Create</h4>

                <div class="row">

                    <div class="col-sm-4">
                        <div class="form-group mb-3">
                            <label for="get_by_sku" class="form-label">GET BY SKU</label>
                            <input type="text" class="form-control @error('get_by_sku') is-invalid @enderror"
                                name="get_by_sku" id="get_by_sku" required />
                            <button class="btn btn-success mt-1" type="button" id="get-by-sku-btn"> Get And Set
                            </button>

                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">


                        <form action="{{ route('dropshipping.store') }}" method="POST" class="row"
                            data-parsley-validate="" enctype="multipart/form-data" id="product-create-form">
                            @csrf

                            <input type="hidden" value="dropshipping_product" name="product_type" />

                            {{-- col-end --}}
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Product Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name') }}" id="name" readonly required />
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label for="sku" class="form-label">SKU</label>
                                    <input type="text" class="form-control" name="sku" id="sku" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="category_id" class="form-label">Categories *</label>
                                    <select class="form-control select2 @error('category_id') is-invalid @enderror"
                                        name="category_id" value="{{ old('category_id') }}" id="category_id" required>
                                        <option value="">Select..</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                            <!-- col end -->
                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="subcategory_id" class="form-label">SubCategories (Optional)</label>
                                    <select class="form-control select2 @error('subcategory_id') is-invalid @enderror"
                                        id="subcategory_id" name="subcategory_id" data-placeholder="Choose ...">
                                        <optgroup>
                                            <option value="">Select..</option>
                                        </optgroup>
                                    </select>
                                    @error('subcategory_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="category_id" class="form-label">Brands (Optional)</label>
                                    <select class="form-control select2 @error('brand_id') is-invalid @enderror"
                                        value="{{ old('brand_id') }}" name="brand_id">
                                        <option value="">Select..</option>
                                        @foreach ($brands as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('brand_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- col end -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="purchase_price" class="form-label">Wholesale Price *</label>
                                    <input type="number"
                                        class="form-control @error('purchase_price') is-invalid @enderror"
                                        name="purchase_price" value="{{ old('purchase_price') }}" id="purchase_price"
                                        readonly />
                                    @error('purchase_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- col-end -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="old_price" class="form-label">Regular Price *</label>
                                    <input type="number"
                                        class="form-control @error('old_price') is-invalid @enderror" name="old_price"
                                        value="{{ old('old_price') }}" id="old_price" />
                                    @error('old_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col-end -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="new_price" class="form-label">Sale Price *</label>
                                    <input type="number"
                                        class="form-control @error('new_price') is-invalid @enderror" name="new_price"
                                        value="{{ old('new_price') }}" id="new_price"  />
                                    @error('new_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>




                            <!--<div class="col-md-4">-->
                            <!--    <div class="form-group mb-3">-->
                            <!--        <label for="stock" class="form-label">Stock *</label>-->
                            <!--        <input type="number" class="form-control @error('stock') is-invalid @enderror"-->
                            <!--            name="stock" value="{{ old('stock') }}" id="stock" />-->
                            <!--        @error('stock')
    -->
                                <!--            <span class="invalid-feedback" role="alert">-->
                                <!--                <strong>{{ $message }}</strong>-->
                                <!--            </span>-->
                                <!--
@enderror-->
                            <!--    </div>-->
                            <!--</div>-->

                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="roles" class="form-label">Size (Option)</label>
                                    <select class="form-control select2" name="proSize[]" multiple="multiple">
                                        <option value="">Select</option>
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}">{{ $size->sizeName }}</option>
                                        @endforeach
                                    </select>
                                    @error('sizes')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="color" class="form-label">Color (Optional)</label>
                                    <select class="form-control select2" name="proColor[]" multiple="multiple">
                                        <option value="">Select</option>
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}">{{ $color->colorName }}</option>
                                        @endforeach
                                    </select>
                                    @error('colors')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- col-end -->
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="pro_unit" class="form-label">Product Unit (Optional)</label>
                                    <input type="text" class="form-control @error('pro_unit') is-invalid @enderror"
                                        name="pro_unit" value="{{ old('pro_unit') }}" id="pro_unit" />
                                    @error('pro_unit')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-4">
                                <label for="image">Image *</label>
                                <div class="clone hide" style="display: none;">
                                    <div class="control-group input-group">
                                        <input type="text" name="image[]" class="form-control" />
                                        <div class="input-group-btn">
                                            <button class="btn btn-danger" type="button">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group control-group increment">
                                    <input type="text" name="image[]"
                                        class="form-control @error('image') is-invalid @enderror" />
                                    <div class="input-group-btn">
                                        <button class="btn btn-success btn-increment" type="button">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                    @error('image')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>



                            <div class="col-sm-4">
                                <div class="form-group mb-3">
                                    <label for="pro_video" class="form-label">Product Video (Optional)</label>
                                    <input type="text"
                                        class="form-control @error('pro_video') is-invalid @enderror"
                                        name="pro_video" value="{{ old('pro_video') }}" id="pro_video" />
                                    @error('pro_video')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>




                            <!--col end -->

                            <div class="col-sm-12 mb-3">
                                <div class="form-group">
                                    <label for="short_description" class="form-label">Short Description</label>
                                    <textarea name="short_description" rows="3" class="form-control summernote" id="short_description"></textarea>
                                </div>
                            </div>

                            <div class="col-sm-12 mb-3">
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" rows="6"
                                        class="summernote form-control @error('description') is-invalid @enderror"></textarea>
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->

                            <!-- col end -->
                            <div class="col-sm-3 mb-3">
                                <div class="form-group">
                                    <label for="status" class="d-block">Status</label>
                                    <label class="switch">
                                        <input type="checkbox" value="1" name="status" checked />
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


                            <div class="col-sm-3 mb-3">
                                <div class="form-group">
                                    <label for="topsale" class="d-block">Hot Deals</label>
                                    <label class="switch">
                                        <input type="checkbox" value="1" name="topsale" />
                                        <span class="slider round"></span>
                                    </label>
                                    @error('topsale')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->

                            <!-- col end -->
                            <div class="col-sm-3 mb-3">
                                <div class="form-group">
                                    <label for="feature_product" class="d-block">Featured Products</label>
                                    <label class="switch">
                                        <input type="checkbox" value="1" name="feature_product" />
                                        <span class="slider round"></span>
                                    </label>
                                    @error('feature_product')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->
                            <div class="col-sm-3 mb-3 d-none">
                                <div class="form-group">
                                    <label for="is_size_price" class="d-block">Multiple</label>
                                    <label class="switch">
                                        <input type="checkbox" value="1" name="is_size_price" />
                                        <span class="slider round"></span>
                                    </label>
                                    @error('is_size_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <!-- col end -->


                            <div>
                                <input type="submit" class="btn btn-success mb-1" value="Submit" />
                            </div>

                        </form>


                    </div>
                </div>
            </div>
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


<script type="text/template" id="sizeOptions">
  <option value="">Select Size</option>
    @foreach ($sizes as $size)
        <option value="{{ $size->id }}">{{ $size->sizeName }}</option>
    @endforeach
</script>

<script>
    let index = 1;

    function addVariant() {
        const container = document.getElementById('priceForm');
        const sizeOptions = document.getElementById('sizeOptions').innerHTML;

        const html = `
        <div class="row my-1 priceRow">
             <div class="col-md-4">
                <input type="text" class="form-control pro_name" name="variants[${index}][pro_name]" placeholder="Product Name">
            </div>
            <div class="col-md-3">
                <select class="form-control size" name="variants[${index}][size]">
                    ${sizeOptions}
                </select>
            </div>

            <div class="col-md-2">
                <input type="number" class="form-control old_price" name="variants[${index}][old_price]" placeholder="Old Price">
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control new_price" name="variants[${index}][new_price]" placeholder="New Price">
            </div>

            <div class="col-md-1">
                <button type="button" class="btn btn-danger removeRow">Remove</button>
            </div>
        </div>
    `;
        container.insertAdjacentHTML('beforeend', html);
        index++;
    }

    // Remove button functionality
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('removeRow')) {
            e.target.closest('.priceRow').remove();
        }
    });
</script>

<script>
    // Remove Row functionality
    $(document).on('click', '.removeRow', function() {
        $(this).closest('.row').remove(); // Remove the row that was clicked
    });

    // Submit the form with structured data
    $('#submit_form').submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        let data = [];

        // Loop through each row and collect data
        $('.price-row').each(function() {
            let size = $(this).find('.size').val();
            let oldPrice = $(this).find('.old_price').val();
            let newPrice = $(this).find('.new_price').val();

            // Add valid data to array
            if (size && oldPrice && newPrice) {
                data.push({
                    size_id: size,
                    old_price: oldPrice,
                    new_price: newPrice
                });
            }
        });


        console.log("data", data)
        return;
        // Send via AJAX
        $.ajax({
            url: '/store-prices', // Laravel route
            method: 'POST',
            data: JSON.stringify({
                _token: $('meta[name="csrf-token"]').attr('content'),
                prices: data
            }),
            contentType: "application/json", // Ensure content type is JSON
            success: function(response) {
                alert('Saved successfully!');
            },
            error: function(err) {
                console.log(err); // Log any errors for debugging
                alert('Something went wrong!');
            }
        });
    });
</script>





<script>
    $(".summernote").summernote({
        placeholder: "Enter Your Text Here",
    });
</script>

<script type="text/javascript">
    // category to sub
    $("#category_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "{{ url('ajax-product-subcategory') }}?category_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#subcategory_id").empty();
                        $("#subcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#subcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#subcategory_id").empty();
                    }
                },
            });
        } else {
            $("#subcategory_id").empty();
        }
    });

    // subcategory to childcategory
    $("#subcategory_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "{{ url('ajax-product-childcategory') }}?subcategory_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#childcategory_id").empty();
                        $("#childcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#childcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#childcategory_id").empty();
                    }
                },
            });
        } else {
            $("#childcategory_id").empty();
        }
    });
</script>

<script>
    $(document).ready(function() {
        $('.select2').select2(); // Activate Select2

        // Add more file input dynamically
        $(".btn-increment").click(function() {
            let newInput = $(".clone").html(); // Clone template
            $(".increment").append(newInput); // Append new row
            $('.increment .select2').last()
                .select2(); // Reinitialize Select2 only for the newly added element
        });

        // Remove file input
        $(document).on("click", ".btn-remove", function() {
            $(this).closest(".row").remove();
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

    // category to sub
    $("#category_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "{{ url('ajax-product-subcategory') }}?category_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#subcategory_id").empty();
                        $("#subcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#subcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#subcategory_id").empty();
                    }
                },
            });
        } else {
            $("#subcategory_id").empty();
        }
    });

    // subcategory to childcategory
    $("#subcategory_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "{{ url('ajax-product-childcategory') }}?subcategory_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#childcategory_id").empty();
                        $("#childcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#childcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#childcategory_id").empty();
                    }
                },
            });
        } else {
            $("#childcategory_id").empty();
        }
    });
</script>





<script>
    $(document).ready(function() {

        const fetchBySkuUrl = "{{ url('admin/dropshipping/get-by-sku') }}/";
        const imageBaseUrl = "https://freelancerbangladesh.com/";

        const $form = $('#product-create-form');
        const $skuInput = $('#get_by_sku');
        const $skuButton = $('#get-by-sku-btn');

        // =========================
        // INIT SUMMERNOTE
        // =========================
        $(".summernote").summernote({
            placeholder: "Enter Your Text Here",
            height: 150,
        });

        // =========================
        // ALWAYS READONLY FIELDS
        // =========================
        const readonlyFields = [
            '#name',
            '#sku',
            '#stock',
            '#pro_unit',
            '#pro_video',
        ];

        readonlyFields.forEach(id => $(id).prop('readonly', true));
        $('input[name="image[]"]').prop('readonly', true);

        // =========================
        // SKU BUTTON CLICK
        // =========================
        $skuButton.on('click', function(e) {
            e.preventDefault();

            const sku = $skuInput.val().trim();
            if (!sku) {
                alert('Please enter a SKU first.');
                return;
            }

            $skuButton.prop('disabled', true).text('Loading...');

            $.ajax({
                url: fetchBySkuUrl + encodeURIComponent(sku),
                type: 'GET',
                success: function(response) {
                    fillProductForm(response || {});
                    unlockForm();

                    // enforce readonly again
                    readonlyFields.forEach(id => $(id).prop('readonly', true));
                    $('input[name="image[]"]').prop('readonly', true);
                },
                error: function() {
                    alert('Could not fetch product details by SKU.');
                },
                complete: function() {
                    $skuButton.prop('disabled', false).text('Get And Set');
                }
            });
        });

        // =========================
        // FILL PRODUCT FORM
        // =========================
        function fillProductForm(data) {

            console.log('SKU DATA:', data);

            $('#name').val(data.productName || '');
            $('#sku').val(data.sku || '');
            $('#purchase_price').val(data.wholesalePrice || '');
            // $('#old_price').val(data.wholesalePrice || '');
            $('#new_price').val(data.resalePrice || '');
            // $('#stock').val(data.stock || '');
            $('#pro_unit').val(data.unit || '');
            $('#pro_video').val(data.videoUrl || '');

            // ✅ SHORT DESCRIPTION (SUMMERNOTE)
            $('#short_description').summernote('code', data.shortDescription || '');

            // ✅ DESCRIPTION (SUMMERNOTE)
            $('textarea[name="description"]').summernote('code', data.description || '');

            // =========================
            // IMAGES
            // =========================
            const images = [];

            if (data.images && data.images.length) {
                data.images.forEach(img => {
                    images.push(buildImageUrl(img.imagePath));
                });
            }

            if (data.image) {
                images.unshift(buildImageUrl(data.image));
            }

            if (images.length) {
                const $increment = $('.increment');
                $increment.find('input[name="image[]"]').first().val(images[0]);

                const template = $('.clone').html();
                images.slice(1).forEach(path => {
                    const $row = $(template);
                    $row.find('input[name="image[]"]').val(path);
                    $increment.append($row);
                });
            }

            // =========================
            // BRAND
            // =========================
            if (data.brandId) {
                $('select[name="brand_id"]')
                    .val(String(data.brandId))
                    .trigger('change.select2');
            }

            // =========================
            // CATEGORY & SUBCATEGORY
            // =========================
            if (data.categoryId) {
                $('#category_id')
                    .val(String(data.categoryId))
                    .trigger('change.select2');

                loadSubcategory(data.categoryId, data.subcategoryId);
            }
        }

        // =========================
        // LOAD SUBCATEGORY
        // =========================
        function loadSubcategory(categoryId, subcategoryId) {
            if (!categoryId) return;

            $.ajax({
                url: "{{ url('ajax-product-subcategory') }}",
                type: 'GET',
                data: {
                    category_id: categoryId
                },
                success: function(res) {
                    const $sub = $('#subcategory_id');
                    $sub.empty().append('<option value="">Select..</option>');

                    $.each(res, function(key, value) {
                        $sub.append('<option value="' + key + '">' + value + '</option>');
                    });

                    if (subcategoryId) {
                        $sub.val(String(subcategoryId));
                    }

                    $sub.trigger('change.select2');
                }
            });
        }

        // =========================
        // HELPERS
        // =========================
        function buildImageUrl(path) {
            if (!path) return '';
            if (/^https?:\/\//i.test(path)) return path;
            return imageBaseUrl.replace(/\/$/, '') + '/' + path.replace(/^\/+/, '');
        }

        function unlockForm() {
            // $form.find('input, textarea')
            //     .not('#get_by_sku, #name, #sku, #stock, #pro_unit, #pro_video')
            //     .prop('readonly', false);

            $form.find('select')
                .prop('disabled', false)
                .trigger('change.select2');

            $form.find('input[type="checkbox"], input[type="radio"]')
                .prop('disabled', false);

            $('.summernote').summernote('enable');
        }

    });
</script>




@endsection
