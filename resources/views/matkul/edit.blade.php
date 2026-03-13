<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Mata Kuliah</title>
</head>

<body>
    <h1>Edit Mata Kuliah</h1>

    <form action="{{ route('matkul.update', $matkul->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label for="kode">Kode: </label>
            <input type="text" name="kode" id="kode" value="{{ old('kode', $matkul->kode) }}" required>
            @error('kode')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="nama">Nama Mata Kuliah: </label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $matkul->nama) }}" required>
            @error('nama')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="jurusan">Jurusan: </label>
            <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $matkul->jurusan) }}" required>
            @error('jurusan')
                <span style="color: red">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-top: 20px;">
            <button type="submit">Update</button>
            <a href="{{ route('matkul.index') }}"><button type="button">Batal</button></a>
        </div>
    </form>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif
</body>

</html>