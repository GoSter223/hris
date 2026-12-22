@extends('layout.master2')

@section('content')
<div class="page-content" style="background: #f3f4f6; min-height: 100vh;">
    <div class="container-fluid h-100">
        <div class="row g-0 h-100">
            
            {{-- Bagian ilustrasi kiri --}}
            <div class="col-lg-7 d-none d-lg-flex justify-content-center align-items-center position-relative" style="background: #f3f4f6;">
                
                {{-- Logo PLN kiri atas --}}
                <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                    <img src="assets/images/logo.png" alt="Logo PLN" style="width: 120px; height: auto;">
                </div>

                <div class="illustration text-center">
                    <img src="assets/images/ill.png" class="img-fluid" style="max-width: 80%;" alt="Illustration" />
                </div>
            </div>

            {{-- Bagian form kanan --}}
            <div class="col-lg-5 col-md-12 bg-white d-flex align-items-center justify-content-center h-100">
                <div class="card border-0 shadow-sm w-100 h-100 rounded-0">
                    <div class="auth-form-wrapper px-4 py-5 d-flex flex-column justify-content-center h-100">
                        <div class="login-logo text-center">
                            <img src="assets/images/next-hris.png" width="150px" alt="PLN Nusa Daya Logo" class="mb-4" />
                        </div>

                        <h5 class="text-center">Welcome! 👋</h5>
                        <p class="text-center">Please sign-in to your account</p>

                        <form method="POST" action="{{ route('login') }}" class="mt-4">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input id="email" type="text" class="form-control" name="email" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control">
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                            </div>

                            <div class="mb-3 text-center">
                                <input type="checkbox" id="robot-check" required>
                                <label for="robot-check">I’m not a robot</label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
