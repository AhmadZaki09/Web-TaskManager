<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Akun Baru</title>
</head>

<body>

    @include('navbar')

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h1 class="text-center mt-5">Daftar Akun Baru Anda</h1>
                <form action="{{ url('/daftar') }}" method="POST">
                    @csrf

                    <input class="form-control border border-5 mb-3 mt-5" type="text" name="username"
                        placeholder="Buat Username Anda" value="{{ old('username' )}}">

                    <input type="password" class="form-control border border-5 mb-3" name="password"
                        placeholder="Buat Password Anda">

                    <input type="submit" class="form-control border border-5 btn btn-success">

                </form>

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
        </div>
    </div>

</body>

</html>
