@extends('layouts.backendLayout')
@section('title','Add Product')

@section('content')
@push('styles')
   <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/select2.min.css') }}">
@endpush
<div class="container">
        <div class="card">
            <div class="card-header">Add Product</div>
            <div class="card-body">
                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" id="">
                        @error('title')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row my-2">
                        <div class="col-lg-3">
                            <div class="form-group">
                            <label for="">Regullar Price<span class="text-danger">*</span></label>
                             <input type="number" name="price" class="form-control" id="">
                                @error('price')
                                <span class="text-danger">{{ $message }}</span>
                                  @enderror
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                            <label for="">Selling Price</label>
                             <input type="number" name="sell_price" class="form-control" id="">
                              @error('sell_price')
                                <span class="text-danger">{{ $message }}</span>
                                  @enderror
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                            <label for="">Sku</label>
                             <input type="number" name="sku" class="form-control" id="">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                            <label for="">Stock</label>
                             <input type="number" name="stock" class="form-control" id="" value="0">
                              @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                                  @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                         <div class="col-lg-6">
                            <div class="form-group">
                            <label for="">Featured Image</label>
                             <input type="file" name="image" class="form-control" id="">
                              @error('image')
                                <span class="text-danger">{{ $message }}</span>
                                  @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                            <label for="">Gallery Image</label>
                             <input type="file" name="gall_img[]" multiple class="form-control" id="">
                              @error('gall_img.*')
                                <span class="text-danger">{{ $message }}</span>
                                  @enderror
                            </div>
                        </div>                     
                    </div>
                    <div class="form-group my-2">
                        <label for="">Short Detail</label>
                        <textarea class="form-control" name="short_detail" id=""></textarea>
                    </div>
                    <div class="form-group my-2">
                        <label for="">Long Detail</label>
                        <textarea class="form-control" name="long_detail" id=""></textarea>
                    </div>
                    <div class="form-group my-2">
                        <label for="">Additional Info</label>
                        <textarea class="form-control" name="additional_info" id=""></textarea>
                    </div>
                    <div class="form-group">
                        <select class="form-control select2" name="categories[]" id="" multiple="multiple">
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="text-end my-2">
                        <button class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
</div>

@push('scripts')
    <script src="{{ asset('backend/assets/vendor/js/select2.min.js') }}"></script>
    <script>
    $(document).ready(function() {
    $('.select2').select2();
});
    </script>
@endpush
@endsection