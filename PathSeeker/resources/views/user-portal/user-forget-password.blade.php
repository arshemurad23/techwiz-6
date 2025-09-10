<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Career Passport</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="./user-login-assets/style.css" />
    <!-- Unicons -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
  </head>
  <body>


    <!-- Home -->
    <section class="home">
      <div class="form_container">
        <!-- <i class="uil uil-times form_close"></i> -->

        <!-- Login From -->
        <div class="form login_form">
        <form action="{{ url('user-forget-password') }}" method="post">
    @csrf
    <h2>Login</h2>

    @if(session('error'))
        <p class="mt-3 text-danger">{{ session('error') }}</p>
    @endif

    <div class="input_box">
        <input type="email" name="email" placeholder="Enter your name" required />
        <i class="uil uil-envelope-alt email"></i>
    </div>

        <div class="input_box">
        <input type="name" name="key" placeholder="Enter your key" required />
        <i class="uil uil-key-skeleton email"></i>
    </div>

    <div class="input_box">
        <input type="password" name="password" placeholder="Enter new password" required />
        <i class="uil uil-lock password"></i>
    </div>

     <div class="input_box">
        <input type="password" name="confirm_password" placeholder="Enter Confirm password" required />
        <i class="uil uil-lock password"></i>
    </div>

    

    <button class="button">Change Now</button>

    <div class="login_signup">
        Don't have an account? <a href="{{ url('user-registration') }}" id="signup">Signup</a>
    </div>
</form>

        </div>

        <!-- Signup From -->
        <!-- <div class="form signup_form">
          <form action="#">
            <h2>Signup</h2>

            <div class="input_box">
              <input type="email" placeholder="Enter your email" required />
              <i class="uil uil-envelope-alt email"></i>
            </div>
            <div class="input_box">
              <input type="password" placeholder="Create password" required />
              <i class="uil uil-lock password"></i>
              <i class="uil uil-eye-slash pw_hide"></i>
            </div>
            <div class="input_box">
              <input type="password" placeholder="Confirm password" required />
              <i class="uil uil-lock password"></i>
              <i class="uil uil-eye-slash pw_hide"></i>
            </div>

            <button class="button">Signup Now</button>

            <div class="login_signup">Already have an account? <a href="#" id="login">Login</a></div>
          </form>
        </div> -->

      </div>
    </section>
    

    <script src="./user-login-assets/script.js"></script>
  </body>
</html>
