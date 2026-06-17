<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retail Management | Login</title>

    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('build/assets/css/log.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ $errors->first() }}'
            });
        </script>
    @endif

    <div class="body">
        <div class="container" id="container">

            <div class="form-container register-container">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <input type="hidden" name="login_type" value="user">

                    <h1>Login User</h1>

                    <input type="email" name="email" placeholder="Email User" required>

                    <input type="password" name="password" placeholder="Password" required>

                    <button type="submit">
                        Login
                    </button>
                </form>
            </div>

            <div class="form-container login-container">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <input type="hidden" name="login_type" value="admin">

                    <h1>Login Admin</h1>

                    <input type="email" name="email" placeholder="Email Admin" required>

                    <input type="password" name="password" placeholder="Password" required>

                    <button type="submit">
                        Login
                    </button>
                </form>
            </div>

            <div class="overlay-container">
                <div class="overlay">

                    <div class="overlay-panel overlay-left">
                        <h1 class="title">
                            Retail <br> Management
                        </h1>

                        <p>Admin</p>

                        <button class="ghost" id="login" type="button">
                            Login Admin
                            <i class="lni lni-arrow-left login"></i>
                        </button>
                    </div>

                    <div class="overlay-panel overlay-right">
                        <h1 class="title">
                            Retail <br> Management
                        </h1>

                        <p>User</p>

                        <button class="ghost" id="register" type="button">
                            Login User
                            <i class="lni lni-arrow-right register"></i>
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="{{ asset('build/assets/js/log.js') }}"></script>

</body>

</html>