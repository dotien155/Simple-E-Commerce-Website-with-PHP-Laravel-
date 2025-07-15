@extends('admin.layouts.app')
@section('content')
<div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal form-material" method="post" >
                                    @csrf
                                    <div class="form-group">
                                        <label class="col-md-12">Name</label>
                                        <div class="col-md-12">
                                            <input type="text" name="name" placeholder="Name" class="form-control form-control-line" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                        <a href="{{ url('/admin/country') }}">
                                        <button class="btn btn-success" type="submit">Create Country</button>
                                        </a>
        
                                        </div>
                                    </div>
                                </form>
                                @if($errors->any())
                                <div class="alert alert-danger alert-dismissible">
                                <ul>
                                @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                                @endforeach
               </ul>
           </div>
    @endif
        </div>
    </div>
</div>
@endsection