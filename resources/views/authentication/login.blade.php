@extends('authentication.layouts.master')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-8 offset-2">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                </div>

                                <!-- Blade form bypasses Inertia -->
                                <form class="user" method="POST" action="{{ url('login') }}" data-inertia="false">
                                    @csrf

                                    <div class="form-group">
                                        <input type="email" class="form-control form-control-user"
                                               name="email"
                                               placeholder="Enter Email Address..."
                                               value="{{ old('email') }}">
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user"
                                               name="password"
                                               placeholder="Password">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Login
                                    </button>
                                </form>

                                <hr>

                                <!-- Socialite buttons -->
                                <a href="{{ route('socialRedirect','google') }}"
                                   class="btn btn-google btn-user btn-block mb-2">
                                    <i class="fab fa-google fa-fw"></i> Login with Google
                                </a>

                                <a href="{{ route('socialRedirect','github') }}"
                                   class="btn btn-dark btn-user btn-block">
                                    <i class="fab fa-github fa-fw"></i> Login with Github
                                </a>

                                <div class="text-center mt-3">
                                    <a class="small" href="{{ route('register') }}">Create an Account!</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>
@endsection
