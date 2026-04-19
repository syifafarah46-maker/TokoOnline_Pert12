<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back! - Studio Rental Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> 
</head>
<body>

<div class="login-wrapper">

    <div class="login-container">
        
        <div class="login-form-area">
            
            <div class="form-content">
                
                <div class="logo">
                    <span>⚡</span>
                </div>

                <h1>Welcome back!</h1>
                <p class="subtitle">Your work, your team, your flow—all in one place.</p>

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    
                    <div class="social-login">
                        <button type="button" class="social-btn">
                            <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Icon" />
                            Sign In with Google
                        </button>
                        <button type="button" class="social-btn">
                            <img src="https://img.icons8.com/ios-filled/50/000000/mac-os.png" alt="Apple Icon" />
                            Sign In with Apple
                        </button>
                    </div>

                    <div class="separator"><span>Or</span></div>
                    
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Enter your email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required>
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" placeholder="Enter your password" 
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <button type="submit" class="main-action-btn">
                        Sign in with email
                    </button>

                    <p class="help-section">
                        Don't have an account?
                        <a href="{{ route('register') }}">Sign Up</a>
                    </p>
                    
                    @if (session('error'))
                        <div class="session-error">
                            {{ session('error') }}
                        </div>
                    @endif

                </form>
                
            </div>
            
            <div class="footer-links">
                <a href="#">Help</a>
                <span>•</span>
                <a href="#">Terms</a>
                <span>•</span>
                <a href="#">Privacy</a>
            </div>

        </div>

        <div class="image-area" style="background-image: url('{{ asset('images/login_background.jpg') }}');">
        </div>
        
    </div>
</div>

</body>
</html>