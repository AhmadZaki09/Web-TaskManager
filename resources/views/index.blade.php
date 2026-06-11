<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="indexbody">

    @include('navbar')

    <div class="container-fluid">
        <div class="row row1">

            <div class="col-md-2 sidebar">
                <div>
                    <p class="mb-5">By Ahmad Zaki</p>
                    <div class="text-start fs-4">
                        <a href="#tugas"><i class="bi bi-list-task"></i> Tugas</a><br>
                        <a href="#dosen"><i class="bi bi-person-lines-fill"></i> Dosen</a><br>
                        <a href="#matakuliah"><i class="bi bi-book"></i> Mata Kuliah</a>
                    </div>
                </div>
            </div>

            {{-- Tugas --}}
            <div class="col-md-10 content">

                <img class="w-100 mb-3" src="{{ asset('images/task4.jpg') }}" alt="Logo">

                @if (Session::has('message'))
                    <p class="mt-5 alert alert-success alert-dismissible fade show">{{ Session::get('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </p>
                @endif

                @if (Session::has('message2'))
                    <p class="mt-5 alert alert-danger alert-dismissible fade show">{{ Session::get('message2') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </p>
                @endif

                @if ($tasks)
                    @foreach ($tasks as $task)
                        @if (isset($task->notif_msg))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ $task->notif_msg }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                    @endforeach
                @endif


                <h2 class="mt-5 mb-3" id="tugas">Tugas-Tugas Anda</h2>
                <div class="d-flex justify-content-between mb-3">
                    <div class="btn btn-dark"><a class="" href="{{ url('/tugas') }}">Tambah Tugas</a></div>
                    <div class="btn btn-dark"><a class="" href="{{ url('/tugasdone') }}">Tugas Selesai</a>
                    </div>
                </div>
                <div class="table-responsive mb-5">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Deadline</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tasks as $task)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div
                                            class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $task->pelajaran->matakuliah ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        @forelse ($task->pelajaran->lecturer ?? [] as $lecturer)
                                            <div
                                                class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                                {{ $lecturer->name }}
                                            </div>
                                        @empty
                                            -
                                        @endforelse
                                    </td>

                                    <td>
                                        <div
                                            class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $task->description }}
                                        </div>
                                    </td>

                                    <td>
                                        <div
                                            class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $task->status }}
                                        </div>
                                    </td>

                                    <td>
                                        <div
                                            class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $task->deadline }}
                                        </div>
                                    </td>

                                    <td>
                                        <form action="{{ route('tugasselesai', $task->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="btn btn-sm {{ $task->status === 'pending' ? 'btn-success' : 'btn-warning' }}">
                                                {{ $task->status === 'pending' ? 'Selesai' : 'Belum Selesai' }}
                                            </button>
                                        </form>
                                    </td>

                                    <td>
                                        <form action="{{ route('hapustugas', $task->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus tugas ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        Anda belum punya tugas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                {{-- matkul --}}

                <h2 class="mb-3 mt-5 pt-5" id="matakuliah">Daftar Matakuliah</h2>
                <div class="d-flex justify-content-between mb-3">
                    <div class="btn btn-dark ">
                        <a href="{{ url('/matakuliah') }}">Tambah Matakuliah</a><br>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="100">No.</th>
                                <th width="500">Nama Matakuliah</th>
                                <th>SKS</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelajarans as $pelajaran)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pelajaran->matakuliah }}</td>
                                    <td>{{ $pelajaran->sks }}</td>
                                    <td>
                                        <a href="{{ url('/matakuliah/' . $pelajaran->id . '/edit') }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ url('/matakuliah/' . $pelajaran->id . '/delete') }}"
                                            method="get" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus mata pelajaran ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Anda belum punya mata kuliah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Dosen --}}

                <h2 class="mb-3 mt-5 pt-5" id="dosen">Daftar Dosen</h2>
                <div class="d-flex justify-content-between mb-3">
                    <div class="btn btn-dark ">
                        <a href="{{ url('/dosen') }}">Tambah Dosen</a><br>
                    </div>
                </div>
                <div class="table-responsive mb-5">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="100">No.</th>
                                <th width="500">Nama Dosen</th>
                                <th>Mengajar</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lecturers as $lecturer)
                                <tr>
                                    <td> {{ $loop->iteration }}</td>
                                    <td> {{ $lecturer->name }} </td>
                                    <td>
                                        @if ($lecturer->pelajaran->isNotEmpty())
                                            @foreach ($lecturer->pelajaran as $pelajaran)
                                                - {{ $pelajaran->matakuliah }}
                                                <br>
                                            @endforeach
                                        @else
                                            <em>Belum mengajar</em>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('/dosen/' . $lecturer->id . '/edit') }}"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <form action="{{ url('/dosen/' . $lecturer->id . '/delete') }}"
                                            method="get" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus dosen ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
