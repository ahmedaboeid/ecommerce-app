@extends('front.app')
@section('content')
<h1>products page</h1>
<div class="container">
    <div class="row">
        
            @foreach ($products as $product)
            <div class="card" style="width: 18rem;">
            <img src="{{ $product->image }}" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">{{ $product->title }}</h5>
            <h6 class="card-title">{{ $product->user->name}}</h6>
            <p class="card-text">{{ $product->descriptian }}</p>
            <a href="{{ URL('products/'.$product->id) }}" class="btn btn-primary">Go somewhere</a>
        
    </div>
</div>    
@endforeach    
@endsection