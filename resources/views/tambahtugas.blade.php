<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @include('navbar')

    <div class="container">
        <h1 class="mt-5 mb-5 text-center">Tambahkan Tugas Anda</h1>


        <form action="{{ url('/tambahtugas') }}" method="POST">
            @csrf
            <div class="row">

                <div class="col-md-6">
                    <select name="pelajaran_id" class="form-control" required>
                        @foreach ($pelajarans as $pelajaran)
                            <option value="{{ $pelajaran->id }}">{{ $pelajaran->matakuliah }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-5">
                    <input type="text" placeholder="Deskripsi" name="description"
                        class="form-control border border-5" value="{{ old('description') }}">
                </div>

                <div class="col-md-6 mb-5">
                    <input type="datetime-local" placeholder="Deadline" name="deadline" class="form-control border border-5"
                        value="">
                </div>

                <div class="col-md-6">
                    <button type="submit" class="form-control btn btn-primary"><strong>-></strong></button>
                </div>
            </div>
        </form>

        @if ($errors->any())
            <div class="alert alert-danger col-md-6">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
