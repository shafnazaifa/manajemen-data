<h2>Tambah Siswa</h2>

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    Nama: <input type="text" name="nama"><br>
    Kelas: <input type="text" name="kelas"><br>
    Jurusan: <input type="text" name="jurusan"><br>
    
    <button type="submit">Simpan</button>
</form>

