@extends('layouts.frontendLayout')
    
@section('content')
    <section id="banner">
        <div class="container my-2">
            <div class="row">
                <div class="slider col-lg-8">
                   <div class="slider-banner">
                    <div><img src="{{ asset('frontend/assets/image/banner/img 1.png') }}" alt="" class="img-fluid"></div>
                    <div><img src="{{ asset('frontend/assets/image/banner/img 2 (1).png') }}" alt="" class="img-fluid"></div>
                    <div><img src="{{ asset('frontend/assets/image/banner/img 3.png') }}" alt="" class="img-fluid"></div>
                   </div>
                </div>
                <div class="col-lg-4 d-flex justify-content-between flex-column">
                     <div class="banner-card">
                    <img src="{{ asset('frontend/assets/image/banner/img 2 (1).png') }}" alt="" class="img-fluid">
                    </div>
                     <div class="banner-card">
                    <img src="{{ asset('frontend/assets/image/banner/img 3.png') }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="category" class="mb-4">
         <h4 class="text-center mb-2">All Category</h4>
        <div class="container">
        @foreach ($categories as $category)
            <div class="category-card">
               <a href="{{ route('frontend.category.show',$category->slug) }}">
                 <img src="{{ $category->icon ? asset('storage/'.$category->icon) : asset('frontend/assets/Placeholder.png') }}" alt="" class="img-fluid mb-2">
                <h6>{{ $category->title }}</h6>
               </a>
            </div>    
      @endforeach 
        </div>
    </section>

    <section id="product">
        <div class="container">
              <h3 class="ms-auto mb-2">Top Selling</h3>
            <div class="row">
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <section id="product">
        <div class="container">
              <h3 class="ms-auto my-2">All Product</h3>
            <div class="row">
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    <div class="discount">
                        <span>10%</span>
                    </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                 <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="product-cart">
                        <div class="product-cart-img">
                        <img src="{{ asset('frontend/assets/image/product/add_card ') }}2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="product-cart-info">
                        <h5>Fashion</h5>
                        <p>
                            <ins>2000Tk</ins>
                            <del>2200Tk</del>
                        </p>
                        <a href=""><button><i class="fa-solid fa-cart-shopping"></i>Order Now</button></a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
