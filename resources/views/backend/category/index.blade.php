@extends('layouts.backendLayout')

@section('title','category')


@section('content')
    <div class="container-pluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">{{ $editedcategory ? 'Edit':'Add' }}Category</div>
                    <div class="card-body">
                        <form action="{{ route($editedcategory ? 'category.update':'category.store',$editedcategory?->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @if ($editedcategory)
                            @method('patch')
                            @endif
                            <div class="form-group">
                                <label for="">Category Title</label>
                                <input class="form-control" type="text" name="title" id="" value="{{ $editedcategory?->title }}">
                                @error('title')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group my-1">
                                <label for="">Category Icon</label>
                                @if ($editedcategory)
                                    <img class="d-block my-1" height="40px" src="{{ asset('storage/'.$editedcategory?->icon) }}" alt="">
                                @endif
                                <input class="form-control" type="file" name="category_icon" id="">
                                @error('category_icon')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group my-1">
                                <label for="">Parent Category</label>
                                <select class="form-control" name="parentCategory" id="">
                                    <option disabled selected>-- Select A Category--</option>
                                    @foreach ($categories as $category)
                                    <option {{ $category->id == $editedcategory?->category_id ? 'selected':''}} value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="btn btn-primary mt-2">{{ $editedcategory ? 'Update':'Add' }} Category</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">Category Lists</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <tr>
                                <th>Sl.</th>
                                <th>Cateory Name</th>
                                <th class="text-center">Featured</th>
                                <th class="text-center">Action</th>
                            </tr>

                            @forelse ($categories as $key=>$category)
                            <tr>
                                <td>{{ $categories->firstItem()+$key }}</td>
                                <td><img width="40px" class="me-1" src="{{ asset('storage/'.$category->icon) }}" alt="">{{ $category->title }}</td>
                                <td class="text-center">
                                    <a href="{{ route('category.featured',$category->id) }}"><i class="bx bx{{ $category->featured ? 's':'' }}-star text-warning"></i></a>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('category.index',$category->id) }}" class="btn btn-sm btn-info">Edit</a>
                                        <a href="{{ route('category.destroy',$category->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                    </div>
                                </td>
                            </tr>


                    @foreach ($category->subcategories as $subcategory)
                         <tr>
                                <td>---</td>
                                <td><img width="40px" class="me-1" src="{{ asset('storage/'.$subcategory->icon) }}" alt="">{{ $subcategory->title }}</td>
                                <td class="text-center">
                                  <a href="{{ route('category.featured',$subcategory->id) }}"><i class="bx bx{{ $subcategory->featured ? 's':'' }}-star text-warning"></i></a>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('category.index',$subcategory->id) }}" class="btn btn-sm btn-info">Edit</a>
                                        <a href="{{ route('category.destroy',$subcategory->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                    </div>
                                </td>
                            </tr>
                    @endforeach

                            @empty
                            <tr>
                                <td><p class="text-center">No Category Has Been Found!!</p></td>
                            </tr>
                            @endforelse
                         </table>
                        <div>
                            {{ $categories->links() }}
                        </div>
                     </div>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection