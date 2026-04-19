<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account - Studio Rental</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> 
</head>
<body>

<div class="login-wrapper">

    <div class="login-container">
        
        <div class="login-form-area">
            
            <div class="form-content">
                
                <div class="logo">
                    <span>🎵</span>
                </div>

                <h1>Create Your Account</h1>
                <p class="subtitle">Join us to start booking your perfect sound studio.</p>

                <form method="POST" action="{{ route('register') }}"> 
                    @csrf
                    
                    <div class="social-login">
                        <button type="button" class="social-btn">
                            <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google Icon" />
                            Sign Up with Google
                        </button>
                        <button type="button" class="social-btn">
                            <img src="https://img.icons8.com/ios-filled/50/000000/mac-os.png" alt="Apple Icon" />
                            Sign Up with Apple
                        </button>
                    </div>

                    <div class="separator"><span>Or</span></div>
                    
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Full Name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required>
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" 
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <input type="password" name="password_confirmation" placeholder="Confirm Password" 
                               class="form-control" required>
                    </div>
                    
                    <button type="submit" class="main-action-btn">
                        Create Account
                    </button>

                    <p class="help-section">
                        Already have an account?
                        <a href="{{ route('login') }}">Sign In</a>
                    </p>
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