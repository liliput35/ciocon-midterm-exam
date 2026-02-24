@extends('layouts.content')

@section('title', 'Features')

@section('content')

<div class="container">
    <h1>Laravel Features</h1>

    <table class="table table-bordered" >
        <thead>
            <tr >
                <th>ID</th>
                <th>Feature Name</th>
                <th>Descriptions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($features as $feature)
                <tr>
                    <td>{{$feature -> id}}</td>
                    <td>{{$feature -> name}}</td>
                    <td>{{$feature -> description}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection