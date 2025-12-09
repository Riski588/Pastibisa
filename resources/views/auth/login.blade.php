<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastibisa | Login</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- MDBootstrap CSS -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css"
        rel="stylesheet"
    />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.5s ease;
        }

        .login-title {
            text-align: center;
            font-weight: 600;
            color: #212529;
            margin-bottom: 25px;
            font-size: 1.5rem;
        }

        label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 14px;
            transition: all 0.3s ease;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: #FFD95B;
            box-shadow: 0 0 5px rgba(255, 217, 91, 0.6);
        }

        .btn-primary {
            background-color: #212529 !important;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary:hover {
            background-color: #FFD95B !important;
            color: #212529 !important;
            font-weight: 600;
        }

        .alert {
            width: 100%;
            max-width: 420px;
            margin-bottom: 15px;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Login Form -->
    <div class="login-container">
        <h3 class="login-title">Login to Pastibisa</h3>

        <!-- Alert Messages -->
        @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif

        @if (Session::get('logout'))
        <div class="alert alert-warning">{{ Session::get('logout') }}</div>
        @endif

        <form method="POST" action="{{ route('login.auth') }}">
            @if (Session::get('success'))
            <div class="alert alert-success my-3">{{ Session::get('success') }}</div>
            @endif
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    type="text"
                    class="form-control"
                    id="email"
                    name="email"
                    placeholder="Email"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Submit
            </button>
        </form>
    </div>

    <!-- MDBootstrap JS -->
    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.js"
    ></script>
</body>

</html>
