@extends('front.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-8 mx-auto">
            <div class="card m-5" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ $Product->image }}" class="img-fluid rounded-start" alt="" height="100%">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ $Product->title }}</h5>
                            <p class="card-text">{{ $Product->descriptian }}</p>
                            <p class="card-text"><small class="text-body-secondary">
                                Last updated {{ $Product->created_at-> diffForHumans() }}</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <h1> Related product</h1>
<div class="container">
    <div class="row">
        
            @foreach ($products as $product)
            <div class="card" style="width: 18rem;">
            <img src="{{ $product->image }}" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">{{ $product->title }}</h5>
            <p class="card-text">{{ $product->descriptian }}</p>
            <a href="{{ URL('products/'.$product->id) }}" class="btn btn-primary">Go somewhere</a>
        
    </div>
</div>    
@endforeach   
</div>
@endsection