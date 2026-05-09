 @php
     $product_discount = 0;
 @endphp
 {{-- @foreach ($cartinfo as $key => $value)
     <tr>
         <td><img height="30" src="{{ public_asset($value->options->image) }}"></td>
         <td>{{ $value->name }}</td>
         <td>
             <div class="qty-cart vcart-qty">
                 <div class="quantity">
                     <button class="minus cart_decrement" value="{{ $value->qty }}"
                         data-id="{{ $value->rowId }}">-</button>
                     <input type="text" value="{{ $value->qty }}" readonly />
                     <button class="plus cart_increment" value="{{ $value->qty }}"
                         data-id="{{ $value->rowId }}">+</button>
                 </div>
             </div>
         </td>
         <td>{{ $value->price }}</td>
         <td class="discount"><input type="number" class="product_discount"
                 value="{{ $value->options->product_discount }}" placeholder="0.00" data-id="{{ $value->rowId }}">
         </td>
         <td>{{ ($value->price - $value->options->product_discount) * $value->qty }}</td>
         <td><button type="button" class="btn btn-danger btn-xs cart_remove" data-id="{{ $value->rowId }}"><i
                     class="fa fa-times"></i></button></td>
     </tr>

     @php
         $product_discount += $value->options->product_discount * $value->qty;
         Session::put('product_discount', $product_discount);
     @endphp
 @endforeach --}}

 @foreach ($cartinfo as $key => $value)
     <tr>
         <td><img height="60" src="{{ public_asset($value->options->image) }}"></td>

         <td class="d-flex gap-1 align-items-center justify-content-between">
             <div class="d-flex gap-0 photos-container">
                 @if (json_decode($value->options->photos))
                     @foreach (json_decode($value->options->photos) as $photo)
                         <img class="object-fit-cover" src="{{ asset('' . $photo) }}" alt=""
                             style="width: 40px; height: 40px; margin: 5px; border: 1px solid #ccc;">
                     @endforeach
                 @else
                     <p>No Image</p>
                 @endif

             </div>
             <span class="download" style="font-size: 20px; cursor: pointer;">
                 <i class="fa-solid fa-download"></i>
             </span>
         </td>

         <td>{{ $value->name }}</td>
         <td>
             <div class="qty-cart vcart-qty">
                 <div class="quantity">
                     <button class="minus cart_decrement" value="{{ $value->qty }}"
                         data-id="{{ $value->rowId }}">-</button>
                     <input type="text" value="{{ $value->qty }}" readonly />
                     <button class="plus cart_increment" value="{{ $value->qty }}"
                         data-id="{{ $value->rowId }}">+</button>
                 </div>
             </div>
         </td>
         <td class="">
             <div class="d-flex justify-content-between align-items-center">
                 <span>{{ $value->options->writing }}</span>
                 <span class="copy-btn" data-text="{{ $value->options->writing }}">
                     <i class="fa-solid fa-copy"></i>
                 </span>
             </div>
         </td>

         <td class="discount">
             <div class="d-flex justify-content-between align-items-center">
                 <span>{{ $value->options->order_note }}</span>
                 <span class="copy-btn" data-text="{{ $value->options->order_note }}">
                     <i class="fa-solid fa-copy"></i>
                 </span>
             </div>

         </td>
         <td>
             <span>Size : {{ $value->options->product_size }}</span>
             <br>

             @if ($value->options->product_color)
                 <span>Color : {{ $value->options->product_color }}</span>
             @else
                 @if ($value->options->image_color)
                     <span>Frame Color : <img class="object-fit-cover" src="{{ public_asset($value->options->image_color) }}"
                             alt="" style="width: 35px; height: 35px; margin: 5px;"></span>
                 @else
                     <p>No Frame Image</p>
                 @endif
             @endif
         </td>
         <td><button type="button" class="btn btn-danger btn-xs cart_remove" data-id="{{ $value->rowId }}"><i
                     class="fa fa-times"></i></button>
         </td>
     </tr>
     @php
         $product_discount += $value->options->product_discount * $value->qty;
         Session::put('product_discount', $product_discount);
     @endphp
 @endforeach

 <script>
     function cart_content() {
         $.ajax({
             type: "GET",
             url: "{{ route('admin.order.cart_content') }}",
             dataType: "html",
             success: function(cartinfo) {
                 $('#cartTable').html(cartinfo)
             }
         });
     }

     function cart_details() {
         $.ajax({
             type: "GET",
             url: "{{ route('admin.order.cart_details') }}",
             dataType: "html",
             success: function(cartinfo) {
                 $('#cart_details').html(cartinfo)
             }
         });
     }
     $(".cart_increment").click(function(e) {
         e.preventDefault();
         var id = $(this).data("id");
         var qty = $(this).val();
         if (id) {
             $.ajax({
                 cache: false,
                 data: {
                     'id': id,
                     'qty': qty
                 },
                 type: "GET",
                 url: "{{ route('admin.order.cart_increment') }}",
                 dataType: "json",
                 success: function(cartinfo) {
                     return cart_content() + cart_details();
                 }
             });
         }
     });
     $(".cart_decrement").click(function(e) {
         e.preventDefault();
         var id = $(this).data("id");
         var qty = $(this).val();
         if (id) {
             $.ajax({
                 cache: false,
                 type: "GET",
                 data: {
                     'id': id,
                     'qty': qty
                 },
                 url: "{{ route('admin.order.cart_decrement') }}",
                 dataType: "json",
                 success: function(cartinfo) {
                     return cart_content() + cart_details();
                 }
             });
         }
     });
     $(".cart_remove").click(function(e) {
         e.preventDefault();
         var id = $(this).data("id");
         if (id) {
             $.ajax({
                 cache: false,
                 type: "GET",
                 data: {
                     'id': id
                 },
                 url: "{{ route('admin.order.cart_remove') }}",
                 dataType: "json",
                 success: function(cartinfo) {
                     return cart_content() + cart_details();
                 }
             });
         }
     });
     $(".product_discount").change(function() {
         var id = $(this).data("id");
         var discount = $(this).val();
         $.ajax({
             cache: false,
             type: "GET",
             data: {
                 'id': id,
                 'discount': discount
             },
             url: "{{ route('admin.order.product_discount') }}",
             dataType: "json",
             success: function(cartinfo) {
                 return cart_content() + cart_details();
             }
         });
     });
     $(".cartclear").click(function(e) {
         $.ajax({
             cache: false,
             type: "GET",
             url: "{{ route('admin.order.cart_clear') }}",
             dataType: "json",
             success: function(cartinfo) {
                 return cart_content() + cart_details();
             }
         });
     }); // pshippingfee from total
     $("#area").on("change", function() {
         var id = $(this).val();
         $.ajax({
             type: "GET",
             data: {
                 id: id
             },
             url: "{{ route('admin.order.cart_shipping') }}",
             dataType: "html",
             success: function(cartinfo) {
                 return cart_content() + cart_details();
             }
         });
     });
 </script>
