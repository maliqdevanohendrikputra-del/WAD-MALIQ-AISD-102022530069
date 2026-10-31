@extends('layouts.app')

@section('title', 'Modul C - Data Mahasiswa')

@section('content')

    <h1>Input Data Mahasiswa (Modul C)</h1>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <label>NIM:</label><br>
        <input type="text" name="nim" placeholder="Masukkan NIM" value="{{ old('nim') }}" required><br>
        @error('nim')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" placeholder="Masukkan Nama" value="{{ old('nama') }}" required><br>
        @error('nama')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Angkatan:</label><br>
        <input type="number" name="angkatan" placeholder="2023" value="{{ old('angkatan') }}" required><br>
        @error('angkatan')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>SKS Lulus:</label><br>
        <input type="number" name="sks_lulus" placeholder="120" value="{{ old('sks_lulus') }}" required><br>
        @error('sks_lulus')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Status Keaktifan:</label><br>
        <select name="status">
            <option value="Aktif">Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Lulus">Lulus</option>
        </select><br><br>

        <input type="submit" value="Simpan Data">
    </form>

    <hr>

    <h2>Data Mahasiswa</h2>

    <table border="2">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>SKS Lulus</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @foreach ($mahasiswas as $mahasiswa)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $mahasiswa->nim }}</td>
            <td>{{ $mahasiswa->nama }}</td>
            <td>{{ $mahasiswa->angkatan }}</td>
            <td>{{ $mahasiswa->sks_lulus }}</td>
            <td>{{ $mahasiswa->status }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}">Edit</a> |
                <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST"
                      style="display:inline; background:none; padding:0; width:auto;"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            style="background:none; border:none; padding:0; color:blue; text-decoration:underline; cursor:pointer; font:inherit;">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

@endsection