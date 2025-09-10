<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin-login-assets/css/style.css') }}">
    <style>
        body {
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-header {
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #2e7d32;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #666;
            font-size: 16px;
        }
        
        .login-form {
            text-align: left;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        
        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        
        .form-control {
            padding-left: 45px;
            height: 50px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: #4CAF50;
        }
        
        .btn-login {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #4CAF50, #2e7d32);
            border: none;
            border-radius: 25px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }
        
        .login-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-shield-alt"></i> Admin Dashboard</h1>
            <p>Sign in to manage your application</p>

           @if(session('error'))
    <p class="mt-3 text-danger">{{session('error')}}</p>
@endif

 

        </div>


        {{-- ✅ Laravel Form --}}
        <form action="{{ url('admin-forget-password') }}" method="post" class="login-form">
            @csrf 
            <div class="form-group">
                <i class="fas fa-user"></i>
                <input type="text" name="uname" class="form-control" placeholder="User Name" required>
            </div>

             <div class="form-group">
                <i class="fas fa-key"></i>
                <input type="text" name="key" class="form-control" placeholder="Admin Key" required>
            </div>
            
            <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            
             <div class="form-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Change Password
            </button>
        </form>

        <div class="login-footer">
            <p style="font-size: 14px;">
                <i class="fas fa-info-circle"></i> 
                <a href="{{ url('admin-login') }}">Remember Password?</a>
            </p>
        </div>
    </div>
</body>
</html>
