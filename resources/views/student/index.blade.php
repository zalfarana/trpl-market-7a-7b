<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<main class="container">

    <!-- START FORM -->
    <div class="my-3 p-3 bg-body rounded shadow-sm">

        {{-- ALERT --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form action="" method="post">
            @csrf

            @if (Route::current()->uri == 'student/{id}')
                @method('PUT')
            @endif

            <div class="row">

                <!-- Kolom Kiri -->
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">NIM</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="nim"
                                value="{{ isset($student['nim']) ? $student['nim'] : old('nim') }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Nama</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" name="nama"
                                value="{{ isset($student['nama']) ? $student['nama'] : old('nama') }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Prodi</label>
                        <div class="col-sm-8">
                            <select class="form-control" name="prodi">
                                <option value="">Pilih Prodi</option>
                                <option value="TRM" {{ (isset($student['prodi']) && $student['prodi']=='TRM') ? 'selected' : '' }}>TRM</option>
                                <option value="TRMK" {{ (isset($student['prodi']) && $student['prodi']=='TRMK') ? 'selected' : '' }}>TRMK</option>
                                <option value="TRPL" {{ (isset($student['prodi']) && $student['prodi']=='TRPL') ? 'selected' : '' }}>TRPL</option>
                                <option value="TL" {{ (isset($student['prodi']) && $student['prodi']=='TL') ? 'selected' : '' }}>TL</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-6">
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Tanggal Lahir</label>
                        <div class="col-sm-8">
                            <input type="date" class="form-control" name="tanggal_lahir"
                                value="{{ isset($student['tanggal_lahir']) ? $student['tanggal_lahir'] : old('tanggal_lahir') }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Email</label>
                        <div class="col-sm-8">
                            <input type="email" class="form-control" name="email"
                                value="{{ isset($student['email']) ? $student['email'] : old('email') }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Alamat</label>
                        <div class="col-sm-8">
                            <textarea name="alamat" class="form-control">{{ isset($student['alamat']) ? $student['alamat'] : old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mb-3 row">
                <div class="col-sm-6 d-grid gap-2">
                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                </div>
            </div>
        </form>
    </div>
    <!-- END FORM -->

    @if (Route::current()->uri == 'student')
    <!-- START DATA -->
    <div class="my-3 p-3 bg-body rounded shadow-sm">

        <h5 class="mb-3">Data Mahasiswa</h5>

        <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>Tanggal Lahir</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $i = $students['from']; ?>
                @foreach ($students['data'] as $data)
                <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $data['nim'] }}</td>
                    <td>{{ $data['nama'] }}</td>
                    <td>{{ $data['prodi'] }}</td>
                    <td>{{ date('d/m/Y', strtotime($data['tanggal_lahir'])) }}</td>
                    <td>{{ $data['email'] }}</td>
                    <td class="text-start">{{ $data['alamat'] }}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ url('student/'.$data['id']) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ url('student/'.$data['id']) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php $i++; ?>
                @endforeach
            </tbody>
        </table>
        @if ($students['links'])
        <nav>
            <ul class="pagination">
                @foreach ($students['links'] as $item)
                    <li class="page-item {{ $item['active'] ? 'active' : '' }} {{ $item['url2'] == null ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $item['url2'] }}">
                            {!! $item['label'] !!}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        @endif
    </div>
    <!-- END DATA -->
    @endif

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>