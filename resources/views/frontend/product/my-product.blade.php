@extends('frontend.layouts.app')

@section('content')
    <div class="table-responsive cart_info">
        <table class="table table-condensed">
            <thead>
                <tr class="cart_menu">
                    <td class="id">ID</td>
                    <td class="name">Name</td>
                    <td class="img">Image</td>
                    <td class="price">Price</td>
                    <td class="action">action</td>
                    
                </tr>
            </thead>
            <tbody>
            <?php 
                foreach( $getProducts as $p){
                 
                    $arrImg = json_decode($p->img, true); // chuyển chuỗi JSON thành mảng
                  
            ?>
                <tr>
                    <td class="id">
                        <p>{{ $p->id }}</p>
                    </td>
                    <td class="name">
                        <p>{{ $p->name }}</p>
                    </td>
                    <td class="img">
                        <a href=""><img src="{{ asset('upload/product/'. $arrImg[0]) }}" alt="" width="70" height="80"></a>
                    </td>
                    
                    <td class="price">
                        <p>{{ $p->price }}$</p>
                        
                    </td>
                    
                    <td class="action">
                        <a href="{{ url('/frontend/edit-product/'.$p->id) }}">edit</a>
                        <a>delete</a>
                    </td>
                    
                </tr>
            <?php 
                }
            ?>
            
            </tbody>
        </table>
    </div>
@endsection