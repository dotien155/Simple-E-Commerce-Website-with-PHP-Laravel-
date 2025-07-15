@extends('frontend.layouts.app')
@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Update Product</h2>
    <div class="signup-form"><!--sign up form-->
        <h2>Update Product!</h2>
        <form method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <div class="col-md-12">
                <input type="text"  name="name" value="{{ $getProducts -> name }}" required/> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                <input type="text" name="price"  value="{{ $getProducts -> price }}" required/> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <select class="form-control form-control-line" name="id_category">
                        <option  value="{{ $getProducts -> id_category }}" >{{ $currentCategory->name }}</option>
                        @foreach ($categories as $cate)
                            <option value="{{ $cate->id }}"> {{ $cate->name }} </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <select class="form-control form-control-line" name="id_brand">
                        <option  value="{{ $getProducts -> id_brand }}" >{{ $currentBrand->name }}</option>
                        @foreach ($brands as $b)
                            <option value="{{ $b->id }}"> {{ $b->name }} </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <select class="form-control form-control-line" name="status" id="status">
                        <option value="">Please choose status</option>
                        <option value="1" {{ $getProducts ->status == 1 ? 'selected' : '' }}>Sale</option>
                        <option value="0" {{ $getProducts ->status == 0 ? 'selected' : '' }}>New</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12" id="sale" style="display: none;">
                    <input type="text" name="sale" value="{{ $getProducts->sale }}" style="width: 250px; display: inline-block;">
                    <span>%</span>
                </div>
            </div>            

            <div class="form-group">
                <div class="col-md-12">
                    <input type="text" name="company" value="{{ $getProducts -> company }}" required/> 
                </div>
            </div>
            <!-- up them hinh -->
            <div class="form-group">
                <div class="col-md-12">
                    <input type="file" name="img[]"  multiple> 
                </div>
            </div>
            <!-- up them hinh -->

            <!-- checkbox xoa hinh cu -->
            <div class="form-group">
                <div class="col-md-12" style="display: flex; ">
                     @foreach($old_img as $filename)
                     <div style="text-align: center;">
                        <img src="{{ asset('upload/product/'. $filename) }}" alt="" style="width: 70px; height: 80px;">
                        <input type="checkbox" name="de_img[]" value="{{ $filename }}">
                     </div>
                    @endforeach
                </div>
            </div>

            @if($errors->has('new_img'))
                <div class="text-danger">{{ $errors->first('new_img') }}</div>
            @endif

            <!-- checkbox xoa hinh cu -->
            <div class="form-group">
                <div class="col-md-12">
                    <textarea rows="5" class="form-control form-control-line">{{ $getProducts -> detail }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-default">Update!</button>
        </form>
    </div>
</div>

@endsection
@section('product')
<script>
    $(document).ready(function(){
       //kiem tra status khi vua load trang
        if($('#status').val() === '1') {
            $('#sale').show();
        } else {
            $('#sale').hide();
        }

        //xu ly khi nguoi dung thay doi status
        $('#status').change(function(){
            console.log( $(this).val());
            if($(this).val() === '1'){
               $('#sale').show();
            }else{
                $('#sale').hide();
            }
        });

    });
    
</script>
@endsection