<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Registration Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="./user-registration-assets/style.css">
  
</head>
<body>
  <div class="container">
    <!-- Title section -->
    <div class="title">Registration</div>
    <div class="content">

    @if(session('error'))
    <p class="mt-3 text-danger">{{session('error')}}</p>
@endif

      <!-- Registration form -->
      <form action="{{ url('add-user') }}" method="post">
    @csrf
    <div class="user-details">

        <!-- Full Name -->
        <div class="input-box">
            <span class="details">Full Name</span>
            <input type="text" name="uname" placeholder="Enter your full name" required>
        </div>

        <!-- Email -->
        <div class="input-box">
            <span class="details">Email</span>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <!-- Role -->
        <div class="input-box">
            <span class="details">Role</span>
            <select name="role" required>
                <option value="" disabled selected>Select your role</option>
                <option value="student">Student</option>
                <option value="graduate">Graduate</option>
                <option value="professional">Professional</option>
            </select>
        </div>

        <!-- Key Number -->
        <div class="input-box">
            <span class="details">User Key</span>
            <input type="text" name="key" placeholder="Enter your any key" required>
        </div>

        <!-- Password -->
        <div class="input-box">
            <span class="details">Password</span>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <!-- Confirm Password -->
        <div class="input-box">
            <span class="details">Confirm Password</span>
            <input type="password" name="password_confirmation" placeholder="Confirm your password" required>
        </div>

        <!-- Submit Button -->
        <div class="button">
            <button>Register</button>
        </div>
    </div>
      <div class="login_signup">You have Already an  account? <a href="{{ url('user-login') }}" id="signup">Login</a></div>
</form>

    </div>
  </div>
</body>
</html>
