@extends('frontend.layouts.app')
@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Create Product</h2>
    <div class="signup-form"><!--sign up form-->
        <h2>Create New Product!</h2>
        <form method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <div class="col-md-12">
                <input type="text" placeholder="Name" name="name" required/> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                <input type="text" placeholder="Price" name="price" required/> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <select class="form-control form-control-line" name="id_category">
                        <option value="">Please choose gategory</option>
                        @foreach ($categories as $cate)
                            <option value="{{ $cate->id }}"> {{ $cate->name }} </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <select class="form-control form-control-line" name="id_brand">
                        <option value="">Please choose brand</option>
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
                        <option value="1">Sale</option>
                        <option value="0">New</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12" id="sale" style="display: none;">
                    <input type="text" name="sale"   style="width: 250px; display: inline-block;">
                    <span>%</span>
                </div>
            </div>            

            <div class="form-group">
                <div class="col-md-12">
                <input type="text" placeholder="Company profile" name="company" required/> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                <input type="file" name="img[]"  multiple> 
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12">
                    <textarea rows="5" class="form-control form-control-line" placeholder="Detail" name="detail" ></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-default">Create!</button>
        </form>
    </div>
</div>

@endsection
@section('product')
<script>
    $(document).ready(function(){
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