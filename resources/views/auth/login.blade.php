<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Task Manager</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            margin:0;
            padding:0;
            height:100vh;
            background: linear-gradient(135deg,#0f172a,#1e3a8a,#06b6d4);
            display:flex;
            justify-content:center;
            align-items:center;
            font-family: 'Segoe UI', sans-serif;
            overflow:hidden;
        }

        .login-card{
            width:100%;
            max-width:450px;
            background: rgba(255,255,255,0.1);
            border:1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(15px);
            border-radius:25px;
            padding:40px;
            box-shadow:0 15px 35px rgba(0,0,0,0.3);
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform: translateY(30px);
            }
            to{
                opacity:1;
                transform: translateY(0);
            }
        }

        .logo{
            width:80px;
            height:80px;
            background: linear-gradient(135deg,#3b82f6,#06b6d4);
            border-radius:20px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;
            margin-bottom:20px;
            color:white;
            font-size:35px;
            box-shadow:0 10px 20px rgba(59,130,246,0.4);
        }

        .title{
            color:white;
            text-align:center;
            font-weight:700;
            margin-bottom:5px;
        }

        .subtitle{
            text-align:center;
            color:#dbeafe;
            margin-bottom:30px;
        }

        .form-control{
            height:55px;
            border-radius:14px;
            border:none;
            padding-left:50px;
            background: rgba(255,255,255,0.15);
            color:white;
            font-size:15px;
        }

        .form-control::placeholder{
            color:#d1d5db;
        }

        .form-control:focus{
            background: rgba(255,255,255,0.2);
            color:white;
            box-shadow:none;
            border:1px solid #38bdf8;
        }

        .input-group{
            position:relative;
        }

        .input-icon{
            position:absolute;
            top:17px;
            left:18px;
            color:#cbd5e1;
            z-index:10;
        }

        .login-btn{
            height:55px;
            border:none;
            border-radius:14px;
            background: linear-gradient(135deg,#2563eb,#06b6d4);
            font-size:18px;
            font-weight:600;
            transition:0.3s;
            box-shadow:0 10px 20px rgba(37,99,235,0.3);
        }

        .login-btn:hover{
            transform:translateY(-3px);
            box-shadow:0 15px 25px rgba(37,99,235,0.4);
        }

        .register-link{
            color:#e0f2fe;
            text-decoration:none;
            font-weight:500;
            transition:0.3s;
        }

        .register-link:hover{
            color:white;
        }

        .alert{
            border-radius:12px;
        }

    </style>

</head>

<body>

    <div class="login-card">

        <!-- Logo -->
        <div class="logo">

            <i class="bi bi-check2-square"></i>

        </div>

        <!-- Heading -->
        <h2 class="title">

            Welcome Back

        </h2>

        <p class="subtitle">

            Login to manage your daily tasks

        </p>

        <!-- Error -->
        @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

        @endif

        <!-- Form -->
        <form action="/login-user"
              method="POST">

            @csrf

            <!-- Email -->
            <div class="mb-3 input-group">

                <i class="bi bi-envelope-fill input-icon"></i>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter your email">

            </div>

            <!-- Password -->
            <div class="mb-4 input-group">

                <i class="bi bi-lock-fill input-icon"></i>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password">

            </div>

            <!-- Button -->
            <button class="btn text-white login-btn w-100">

                <i class="bi bi-box-arrow-in-right me-2"></i>

                Login

            </button>

        </form>

        <!-- Register -->
        <div class="text-center mt-4">

            <span class="text-light">

                Don't have an account?

            </span>

            <a href="/register"
               class="register-link">

                Create Account

            </a>

        </div>

    </div>

</body>

</html>