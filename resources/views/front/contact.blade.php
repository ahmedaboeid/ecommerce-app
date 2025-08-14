@extends('front.app')
@section('content')

<div class="container"></div>
    <div class="row">
        <div class="col-8 mx-auto"></div>
            <h1>contact page</h1>
        <form action="{{ URL('send-message') }}" class="form border p-3" action="" method="POST">
            @if($errors->any())
                @foreach ($errors->all() as $error)
                <div class="alert alert-danger p-1">
                    {{ $error }}
                </div>
                @endforeach
            @endif
            @if(session('success')!=null)
                <div class="alert alert-success p-1">
                    {{ session('success') }}
                </div>
            @endif
            @csrf
            <div class="mb3">
                <label for="">Name</label>
                <input type="text" name="name"class="form-control" id="">
            </div>
            <div class="mb3">
                <label for="">Email</label>
                <input type="text" name="email"class="form-control" id="">
            </div>
            <div class="mb3">
                <label for="">message</label>
                <textarea type="text" name="message"class="form-control" id=""></textarea>
            </div>
            <div class="mb3">
                <input type="submit" value="Send message"class="form-control btn btn-primary" id="">   
            </div>
        </form>
    </div>
</div>
@endsection