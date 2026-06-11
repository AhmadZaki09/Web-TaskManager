<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tugas Selesai</title>
</head>

<body>
    @include('navbar')

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mt-5 text-center">Tugas Selesai</h1>

                @if (Session::has('message'))
                    <p class="mt-5 alert alert-success">{{ Session::get('message') }}</p>
                @endif

                @if (Session::has('message2'))
                    <p class="mt-5 alert alert-danger">{{ Session::get('message2') }}</p>
                @endif

                <div>

                    <form class="mt-5" method="get">
                        <div class=" mb-3 row">

                            <div class="col-md-6">
                                <select name="matakuliah" class="form-select border border-5">
                                    <option value="">-- Cari Matakuliah --</option>
                                    @foreach ($allPelajarans as $pelajaran)
                                        <option value="{{ $pelajaran->id }}"
                                            {{ request('matakuliah') == $pelajaran->id ? 'selected' : '' }}>
                                            {{ $pelajaran->matakuliah }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="input-group-append mt-3">
                                <button class="btn btn-success" type="submit">Cari</button>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped table-hover mt-5">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Deadline</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (request('matakuliah') && $tasks->count() == 0)
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Tidak ada tugas untuk Matakuliah <strong>{{ $matakuliah }}</strong>.
                                    </td>
                                </tr>
                            @endif

                            @foreach ($tasks as $task)
                                <tr>
                                    <td> {{ $loop->iteration }}</td>
                                    <td>
                                        <div
                                            class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $task->pelajaran->matakuliah ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @foreach ($task->pelajaran->lecturer ?? [] as $lecturer)
                                            <div
                                                class="{{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                                {{ $lecturer->name }}
                                            </div>
                                        @endforeach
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
                                    {{-- <td>
                                        <form action="{{ route('hapustugas', $task->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <a href=""
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="text-white btn btn-danger btn-sm text-decoration-none">
                                                Hapus
                                            </a>
                                        </form>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $tasks->links() }}
            </div>
        </div>
    </div>

</body>

</html>
