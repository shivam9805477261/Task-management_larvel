<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

        body{
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .register-card{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            color: white;
            overflow: hidden;
        }

        .left-side{
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            padding: 50px 35px;
            height: 100%;
            color: white;
        }

        .left-side h1{
            font-weight: bold;
            font-size: 38px;
        }

        .left-side p{
            opacity: 0.9;
            margin-top: 15px;
        }

        .right-side{
            padding: 45px;
        }

        .form-control{
            height: 50px;
            border-radius: 12px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
        }

        .form-select{
            height: 50px;
            border-radius: 12px;
            background-color: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
        }

        .form-select option{
            color: #0f172a;
        }

        .form-control::placeholder{
            color: #cbd5e1;
        }

        .form-control:focus{
            box-shadow: none;
            border-color: #60a5fa;
            background: rgba(255,255,255,0.12);
            color: white;
        }

        .input-group-text{
            border-radius: 12px 0 0 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
        }

        .btn-register{
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-register:hover{
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37,99,235,0.4);
        }

        .login-link a{
            color: #93c5fd;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover{
            color: white;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card register-card border-0">

                <div class="row g-0">

                    <!-- Left Side -->

                    <div class="col-md-5 d-none d-md-block">

                        <div class="left-side">

                            <h1>
                                Task Manager
                            </h1>

                            <p>
                                Create your free account and manage your daily tasks efficiently with a modern dashboard.
                            </p>

                            <div class="mt-5">

                                <h5>
                                    <i class="fa-solid fa-check-circle me-2"></i>
                                    Easy Task Management
                                </h5>

                                <h5 class="mt-3">
                                    <i class="fa-solid fa-calendar-check me-2"></i>
                                    Track Deadlines
                                </h5>

                                <h5 class="mt-3">
                                    <i class="fa-solid fa-chart-line me-2"></i>
                                    Boost Productivity
                                </h5>

                            </div>

                        </div>

                    </div>

                    <!-- Right Side -->

                    <div class="col-md-7">

                        <div class="right-side">

                            <h2 class="text-center fw-bold mb-4">
                                Create Account
                            </h2>

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="/register-user"
                                  method="POST">

                                @csrf

                                <div class="input-group mb-3">

                                    <span class="input-group-text">
                                        <i class="fa-solid fa-user"></i>
                                    </span>

                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="Enter Full Name"
                                           required>

                                </div>

                                <div class="input-group mb-3">

                                    <span class="input-group-text">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           placeholder="Enter Email Address"
                                           required>

                                </div>

                                <div class="input-group mb-4">

                                    <span class="input-group-text">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>

                                    <input type="password"
                                           name="password"
                                           class="form-control"
                                           placeholder="Enter Password"
                                           required>

                                </div>

                                @if($canChooseRole)

                                <div class="input-group mb-4">

                                    <span class="input-group-text">
                                        <i class="fa-solid fa-user-shield"></i>
                                    </span>

                                    <select name="role"
                                            class="form-select"
                                            required>

                                        <option value="">
                                            Choose Role
                                        </option>

                                        @foreach($roles as $value => $label)

                                            <option value="{{ $value }}"
                                                    @selected(old('role') === $value)>
                                                {{ $label }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                @else

                                <input type="hidden"
                                       name="role"
                                       value="client">

                                @endif

                                <button class="btn btn-register text-white w-100">

                                    <i class="fa-solid fa-user-plus me-2"></i>

                                    Register Now

                                </button>

                            </form>

                            <div class="text-center mt-4 login-link">

                                Already have an account?

                                <a href="/login">
                                    Login Here
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
