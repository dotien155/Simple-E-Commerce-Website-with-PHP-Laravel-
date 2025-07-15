@extends('frontend.layouts.app')
@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">Update user</h2>
        <div class="signup-form"><!--sign up form-->
            <h2>User Update!</h2>
            <form method="post" enctype="multipart/form-data">
                @csrf
                <input type="text" name="name" value="{{  Auth::user()->name }}" required/>
                <input type="email" name="email" value="{{  Auth::user()->email }}" required/>
                <input type="password" name="password" placeholder="Nhap mat khau moi!" value="" required/>
                <input type="text" name="phone" value=" {{ Auth::user()->phone }}" required>
                <input type="text" name="address" value=" {{ Auth::user()->address }}" required>
                <input type="file" name="avatar"  value=" {{ Auth::user()->avatar }}" required>
                <div class="col-sm-12">
                    <select class="form-control form-control-line" name="id_country">
                        <option value="">Chọn quốc gia </option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"> {{ $country->name }} </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-default">Signup</button>
            </form>
        </div>
</div>
        <!-- Hien thi thong bao -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                {{session('success')}}
            </div>
        @endif
        <!-- Hien thi loi -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Thông báo!</h4>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif
@endsection