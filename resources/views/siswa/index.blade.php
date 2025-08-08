<h2>Data Siswa</h2>
<a href="{{route('siswa.create')}}">Tambah Siswa</a>
<table border="1">
    <tr>
        <th>NO</th> <th>Kelas</th> <th>Jurusan</th> <th>Aksi</th>
    </tr>
    @foreach ($data as $siswa)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{$siswa->nama}}</td>
        <td>{{$siswa->kelas}}</td>
        <td>{{$siswa->jurusan}}</td>
    </tr>
    <a href="{{route('siswa.edit', $siswa->id)}}">Edit</a>
    <form action="{{route ('siswa.destroy', $siswa->id)}}" method="POST" style="display:inline;"></form>
        @csrf @method('DELETE')
        <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
        </form>
    </td>
</tr>
        @endforeach
</table>