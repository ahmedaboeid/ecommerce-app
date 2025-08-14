@extends('front.app')
@section('content')

<div class="container"></div>
<div class="row">
    <div class="col-8 mx-auto"></div>
    <h1>Create Account</h1>
    <form action="{{ route('auth.create.user') }}" class="form border p-3" action="" method="POST">
        @if(session('success')!=null)
        <div class="alert alert-success p-1">
            {{ session('success') }}
        </div>
        @endif
        @csrf
        <div class="mb3">
            
            <label for="">Name</label>
            <input type="text" name="name" class="form-control" id="">
            
        </div>
        
        <div class="mb3">
            @error('email')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
            @enderror
            
            <label for="">Email</label>
            <input type="text" name="email" class="form-control" id="">
            
        </div>
            <div class="mb3">
                @error('password')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
            @enderror
                <label for="">password</label>
                <input type="password" name="password" class="form-control" id="">
            </div>

            <div class="mb3">
                <input type="submit" value="Send message" class="form-control btn btn-primary" id="">
            </div>
    </form>
</div>
</div>
@endsection