<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h3>Thông tin người mua:</h3>
    <ul>
        <li><strong>Tên:</strong> {{ $data['name'] }}</li>
        <li><strong>Email:</strong> {{ $data['email'] }}</li>
        <li><strong>Số điện thoại:</strong> {{ $data['phone'] }}</li>
        <li><strong>Địa chỉ:</strong> {{ $data['address'] }}</li>
        <li><strong>Shipping order:</strong> {{ $data['message'] }}</li>
    </ul>

    <h3>Chi tiết đơn hàng:</h3>
    <div class="table-responsive cart_info">
        <table class="table table-condensed">
            <thead>
                <tr class="cart_menu">
                    <td class="image">Item</td>
                    <td class="description"></td>
                    <td class="price">Price</td>
                    <td class="quantity">Quantity</td>
                    <td class="total">Total</td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
              
                    @foreach($data['cart'] as $i)
                        @php
                        $i['img'] = json_decode($i['img'],true);
                        @endphp
                        <tr>
                            <td class="cart_product">
                                <a href=""><img src="{{ url('upload/product/'.$i['img'][0]) }}" alt=""></a>
                            </td>

                            <td class="cart_description">
                                <h4><a href="">{{ $i['name'] }}</a></h4>
                                <p>Web ID: {{ $i['id'] }}</p>
                            </td>
                            <td class="cart_price">
                                <p>${{ $i['price'] }}</p>
                            </td>
                            <td class="cart_quantity">
                                <div class="cart_quantity_button">
                                    <input class="cart_quantity_input" type="text" name="quantity" value="{{ $i['quantity'] }}" autocomplete="off" size="2">
                                </div>
                            </td>
                            <td class="cart_total">
                                <p class="cart_total_price">${{ $i['total_item'] }}</p>
                            </td>

                        </tr>
                    @endforeach
            
                        <tr>
                            <td colspan="4">&nbsp;</td>
                            <td colspan="2">
                                <table class="table table-condensed total-result">
                                    <tr>
                                        <td>Cart Sub Total</td>
                                        <td> ${{ $data['sub_total'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>Exo Tax</td>
                                        <td>${{ $data['eco_tax'] }}</td>
                                    </tr>
                                    <tr class="shipping-cost">
                                        <td>Shipping Cost</td>
                                        <td>Free</td>										
                                    </tr>
                                    <tr>
                                        <td>Total</td>
                                        <td><span>${{ $data['total'] }}</span></td>
                                    </tr>                  
                                </table>
                            </td>
                        </tr>
            </tbody>
        </table>
    </div>


</body>
</html>