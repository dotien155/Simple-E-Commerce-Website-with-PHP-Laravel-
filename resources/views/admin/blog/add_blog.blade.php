@extends('admin.layouts.app')
@section('content')
<div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <h1>Create Blog</h1>
                                <form class="form-horizontal form-material" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label class="col-md-12">Title</label>
                                        <div class="col-md-12">
                                            <input type="text" name="title"  class="form-control form-control-line" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-12">Image</label>
                                        <div class="col-md-12">
                                            <input type="file" name="image"  class="form-control form-control-line" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-12">Description</label>
                                        <div class="col-md-12">
                                            <input type="text" name="description" class="form-control form-control-line" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-12">Content</label>
                                        <div class="col-md-12">
                                            <textarea name="content" id="demo" class="form-control form-control-line" ></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                        <a href="{{ url('/admin/blog') }}">
                                        <button class="btn btn-success" type="submit">Create Blog</button>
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