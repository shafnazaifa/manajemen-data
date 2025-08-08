<h2>Tambah Siswa</h2>
<form action="{{route('siswa.update', $siswa->id)}}" method="POST">
    @csrf @method('PUT')

    Nama: <input type="text" name="nama" value="{{ $siswa->nama }}"><br>
    Kelas: <input type="text" name="kelas" value="{{ $siswa->kelas }}"><br>
    Jurusan: <input type="text" name="jurusan" value="{{ $siswa->jurusan }}"><br>
<button type="submit">Update</button>
    
</form>