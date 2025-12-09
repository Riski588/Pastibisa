<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastibisa | Daftar</title>
    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
        rel="stylesheet" />
    <!-- MDB -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css"
        rel="stylesheet" />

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
    <div class="login-container">
        <h3 class="login-title">Daftar ke Pastibisa</h3>

        @if (Session::get('failed'))
        <div class="alert alert-danger my-3">{{ Session::get('failed') }}</div>
        @endif

        <form method="POST" action="{{ route('signup.register') }}">
            @csrf

            <div class="row mb-4">
                <div class="col">
                    <label for="first_name" class="form-label">First name</label>
                    <input
                        type="text"
                        id="first_name"
                        class="form-control @error('first_name') is-invalid @enderror"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        placeholder="First name">
                    @error('first_name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col">
                    <label for="last_name" class="form-label">Last name</label>
                    <input
                        type="text"
                        id="last_name"
                        class="form-control @error('last_name') is-invalid @enderror"
                        name="last_name"
                        value="{{ old('last_name') }}"
                        placeholder="Last name">
                    @error('last_name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="formEmail" class="form-label">Email address</label>
                <input
                    type="email"
                    id="formEmail"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Email">
                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label for="formPassword" class="form-label">Password</label>
                <input
                    type="password"
                    id="formPassword"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    value="{{ old('password') }}"
                    placeholder="Password">
                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}">Kembali</a>
            </div>
        </form>
    </div>

    <!-- MDB -->
    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.js"></script>
</body>

</html>