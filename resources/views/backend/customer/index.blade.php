@extends('layouts.backendLayout')

@section('content')
    <div class="container-pluid">
        <div class="card">
            <div class="card-header">Customer Lists</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>sl.</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th class="text-center">Action</th>
                        </tr>
                        @forelse ($customers as $key=>$customer)
                        <tr>
                            <td>{{ $customers->firstItem()+$key }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->email }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="" class="btn btn-sm btn-info">Edit</a>
                                    <a href="{{ route('customer.destroy',$customer->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6"><p class="text-center">No Customer Found!!</p></td>
                        </tr>
                         @endforelse
                    </table>
                    <div class="mt-2">
                        {{ $customers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection