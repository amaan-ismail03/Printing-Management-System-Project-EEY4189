<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">
    <title>Register</title>
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Register</h2>
            <p class="auth-subtitle">Welcome To MP Zone Printers! please enter your details</p>
            
            <form action="/register" method="POST" class="auth-form">
              @csrf
                <div class="input-group">
                    <label for="name">Full Name</label>
                    <input name="name" type="text" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label for="address">Address</label>
                    <input name="address" type="text" required>
                    @error('address') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label for="postal_code">Postal code</label>
                    <input name="postal_code" type="text" required>
                    @error('postal_code') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label for="phone_number">Phone Number</label>
                    <input name="phone_number" type="text" required>
                    @error('phone_number') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input name="email" type="text" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input name="password" type="password" required>
                    @error('password') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input name="password_confirmation" type="password" required>
                </div>
                
                <button type="submit" class="auth-btn">Create Account</button>
            </form>
        </div>
    </div>

</body>
</html>