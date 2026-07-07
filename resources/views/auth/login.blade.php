<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Network Configurator {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Auto refresh page every 60 seconds -->
    <meta http-equiv="refresh" content="60">
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <div class="company-branding">
                <h1>Welcome Back</h1>
                <p>Please login to access your projects</p>
            </div>

            <div class="login-form">
                @if(session('status'))
                    <div class="session-status success">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Username -->
                    <div class="form-group">
                        <x-input-label for="username" :value="__('Username')" class="form-label" />
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <x-text-input 
                                id="username" 
                                class="block w-full" 
                                type="text" 
                                name="username" 
                                :value="old('username')" 
                                required 
                                autofocus 
                                autocomplete="username" 
                                placeholder="Enter your username"
                            />
                        </div>
                        <x-input-error :messages="$errors->get('username')" class="input-error" />
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                        </div>
                        @error('password')
                            <div class="input-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="form-footer">
                        <button type="submit" class="login-button">
                            Log In <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="login-footer">
                <p>If you don't have an account, please contact IT Support.</p>
               <p class="copyright">&copy; {{ date('Y') }}. All rights reserved.</p>

            </div>
        </div>

        <div class="login-right">
            <div class="overlay"></div>
        </div>
    </div>
</body>
</html>
