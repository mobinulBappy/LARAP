@extends('layouts.backendLayout')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">Admin Lists</div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table">
                    <tr>
                        <th>Sl.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-center">Action</th>
                    </tr>
                    @foreach ($users as $user)
                    <tr>
                        <td>1</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="" class="btn btn-sm btn-info">Edit</a>
                                <a href="" class="btn btn-sm btn-danger">Delete</a>
                            </div>
                        </td>
                    </tr>
                     @endforeach
                </table>
              </div>  
            </div>
        </div>
    </div>
@endsection