@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal=str_replace(',','',$subtotal);
    $subtotal=str_replace('.00', '',$subtotal);
    $shipping = Session::get('shipping')?Session::get('shipping'):0;
    $discount = Session::get('discount')?Session::get('discount'):0;
@endphp


 <style>
 
 .product-image{
    
    display: flex;
    align-items: center;
    text-align: center;
    
}

        /* remove hard nowrap on small screens */
        @media (max-width: 576px) {


.product-image{
    
    display: flex;
    align-items: center;
    text-align: center;
    justify-content: center;
}}
 
  </style>


<table class="cart_table table table-bordered table-striped text-center mb-0">
         <thead>
                                    <tr>
                                        <th style="width:50%;">Product</th>
                                        <th style="width:15%;">Price</th>
                                        <th style="width:15%;">Quantity</th>
                                        <th style="width:10%;">Total</th>
                                        <th style="width:5%;"></th>
                                    </tr>
                                </thead>

        <tbody>
            
       
         
         
         @foreach (Cart::instance('shopping')->content() as $value)
                                        @php $lineTotal = (int)$value->price * (int)$value->qty; @endphp
                                        <tr class="cart-row" data-rowid="{{ $value->rowId }}"
                                            data-price="{{ (int) $value->price }}">
                                            <td class="text-start">
                                                <a href="{{ route('product', $value->options->slug) }}"
                                                    class="d-flex align-items-center text-decoration-none product-image"
                                                    >

                                                    <img src="{{ public_asset($value->options->image) }}" alt="">

                                                    <span class="fw-semibold text-dark">
                                                        {{ Str::limit($value->name, 40) }}
                                                        ({{ $value->options->product_size }},
                                                        {{ $value->options->product_color }})
                                                    </span>

                                                </a>
                                            </td>


                                            <td>
                                                <div class="money">
                                                    <div class="num">{{ (int) $value->price }}</div>

                                                </div>
                                            </td>

                                            <td>
                                                <div class="quantity">
                                                    <button type="button" class="minus cart_decrement"
                                                        data-id="{{ $value->rowId }}">-</button>
                                                    <input type="text" value="{{ $value->qty }}" readonly />
                                                    <button type="button" class="plus cart_increment"
                                                        data-id="{{ $value->rowId }}">+</button>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="money line-total">{{ $lineTotal }} </div>
                                            </td>

                                            <td>
                                                <button type="button" class="trash-btn cart_remove"
                                                    data-id="{{ $value->rowId }}">
                                                    <i class="fas fa-trash text-danger"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
         
         
        </tbody>
         <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Sub-Total</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="net_total">{{ $subtotal }} </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end px-4">Delivery Charges</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="cart_shipping_cost">{{ $shipping }} </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end px-4 text-danger">Total Amount</th>
                                        <td colspan="2" class="px-4 text-end">
                                            <span id="grand_total"
                                                class="text-danger fw-bold">{{ (int) $subtotal + (int) $shipping }}
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
       </table>
       
       

<script src="{{asset('frontEnd/js/jquery-3.6.3.min.js')}}"></script>
<!-- cart js start -->
<script>
    $('.cart_store').on('click',function(){
    var id = $(this).data('id');
    var qty = $(this).parent().find('input').val();
    if(id){
        $.ajax({
           type:"GET",
           data:{'id':id,'qty':qty?qty:1},
           url:"{{route('cart.store')}}",
           success:function(data){
            if(data){
                return cart_count();
            }
           }
        });
     }
   });

    $('.cart_remove').on('click',function(){
    var id = $(this).data('id');
    if(id){
        $.ajax({
           type:"GET",
           data:{'id':id},
           url:"{{route('cart.remove')}}",
           success:function(data){
            if(data){
                $(".cartlist").html(data);
                return cart_count();
            }
           }
        });
     }
   });

    $('.cart_increment').on('click',function(){
    var id = $(this).data('id');
    if(id){
        $.ajax({
           type:"GET",
           data:{'id':id},
           url:"{{route('cart.increment')}}",
           success:function(data){
            if(data){
                $(".cartlist").html(data);
                return cart_count();
            }
           }
        });
     }
   });

    $('.cart_decrement').on('click',function(){
    var id = $(this).data('id');
    if(id){
        $.ajax({
           type:"GET",
           data:{'id':id},
           url:"{{route('cart.decrement')}}",
           success:function(data){
            if(data){
                $(".cartlist").html(data);
                return cart_count();
            }
           }
        });
     }
   });

    function cart_count(){
        $.ajax({
           type:"GET",
           url:"{{route('cart.count')}}",
           success:function(data){
            if(data){
                $("#cart-qty").html(data);
            }else{
               $("#cart-qty").empty();
            }
           }
        });
   };
</script>
<!-- cart js end -->
