@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
        @if(session('success'))
        <div class="alert alert-success">
        {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
        {{ session('error') }}
        </div>
        @endif

            <div class="card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Title</th>
                                <th scope="col">Image</th>
                                <th scope="col">Description</th>
                                <th scope="col">Content</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $d)
                            <tr>
                                <td> {{ $d->id }}</td>
                                <td> {{ $d->title }}</td>
                                <td> {{ $d->image }}</td>
                                <td> {{ $d->description }}</td>
                                <td> {{ $d->content }}</td>
                                <td><a href="{{ url('/edit_blog/'.$d->id) }}">Edit</a></td>
                                <td><a href="{{ url('/admin/delete_blog/'.$d->id) }}">Delete</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            <a href="{{url('/admin/add_blog') }}"><button class="btn btn-success" >Add Blog</button></a>
                                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection