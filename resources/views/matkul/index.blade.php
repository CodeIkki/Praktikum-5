<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
</head>

<body>
    <h1>Daftar Mata Kuliah</h1>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matkul as $mk)

                <tr>
                    <td>{{ $mk->kode }}</td>
                    <td>{{ $mk->nama }}</td>
                    <td>{{ $mk->jurusan }}</td>
                    <td>
                        <a href="{{ route('matkul.edit', $mk->id) }}">Edit</a>
                        <form action="{{  route('matkul.delete', $mk->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data mata kuliah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <form action="{{ route('matkul.store') }}" method="POST">
        @csrf
        <label for="kode">Kode: </label>
        <input type="text" name="kode" id="kode">
        <label for="nama">Nama Mata Kuliah: </label>
        <input type="text" name="nama" id="nama">
        <label for="jurusan">Jurusan: </label>
        <input type="text" name="jurusan" id="jurusan">

        <button type="submit">Tambah</button>
    </form>
</body>

</html>