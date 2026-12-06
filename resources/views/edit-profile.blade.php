<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/edit-profile.css">
</head>
<body>
    {{-- Main page wrapper --}}
    <div class="container">
        {{-- Card container for the edit form --}}
        <div class="edit-box">
            <h1 class="edit-title">Edit Profile</h1>
            <p class="edit-subtitle">Update your account details below</p>

            {{-- Profile update form --}}
            <form action="/edit-profile" method="POST" class="edit-form">
                @csrf
                @method('PUT')

                {{-- Name Field required --}}
                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                {{-- Email Field required --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                {{-- Address field --}}
                <div class="form-group">
                    <label for="address">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address', $user->address) }}">
                </div>

                {{-- Phone number field --}}
                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                </div>

                {{-- Form submit button --}}
                <button type="submit" class="save-btn">Save</button>
            </form>

            {{-- Navigation link back to profil page --}}
            <p class="back-text">
                <a href="/my_profile">Back to Profile</a>
            </p>
        </div>
    </div>
</body>
</html>