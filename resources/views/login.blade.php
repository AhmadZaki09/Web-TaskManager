<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>

<body>

    @include('navbar')


    <div class="container-fluid">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-5">
                <h1 class="text-center mt-5">Login Akun Anda</h1>
                <form action="{{ url('/login') }}" method="post">
                    @csrf

                    <input type="text" placeholder="Username" name="username"
                        class="form-control border border-5 mb-3 mt-5" value="{{ old('username') }}">

                    <input type="password" name="password" placeholder="Password"
                        class="form-control border border-5 mb-3">

                    <input type="submit" class="form-control border border-5 btn btn-success">

                </form>
                <div class="mt-2">
                    <a class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                        href="{{ url('/daftarform') }}">Buat Akun</a>
                </div>


                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (Session::has('message2'))
                    <p class="mt-3 alert alert-danger">{{ Session::get('message2') }}</p>
                @endif

                @if (Session::has('message'))
                    <p class="mt-5 alert alert-success">{{ Session::get('message') }}</p>
                @endif

            </div>
            <div class="col-md-6 ">
                <img class="w-100 img-fluid"
                    src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/draw2.webp"
                    alt="Logo">
            </div>
        </div>
    </div>

</body>

</html>
