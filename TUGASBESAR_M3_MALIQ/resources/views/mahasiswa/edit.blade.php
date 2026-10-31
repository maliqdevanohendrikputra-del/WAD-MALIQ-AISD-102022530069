@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa')

@section('content')

    <h1>Edit Data Mahasiswa</h1>

    <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
        @csrf
        @method('PUT')

        <label>NIM:</label><br>
        <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required><br>
        @error('nim')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Nama Mahasiswa:</label><br>
        <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required><br>
        @error('nama')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Angkatan:</label><br>
        <input type="number" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required><br>
        @error('angkatan')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>SKS Lulus:</label><br>
        <input type="number" name="sks_lulus" value="{{ old('sks_lulus', $mahasiswa->sks_lulus) }}" required><br>
        @error('sks_lulus')
            <small style="color:red;">{{ $message }}</small><br>
        @enderror
        <br>

        <label>Status Keaktifan:</label><br>
        <select name="status">
            <option value="Aktif" {{ old('status', $mahasiswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Cuti"  {{ old('status', $mahasiswa->status) == 'Cuti'  ? 'selected' : '' }}>Cuti</option>
            <option value="Lulus" {{ old('status', $mahasiswa->status) == 'Lulus' ? 'selected' : '' }}>Lulus</option>
        </select><br><br>

        <input type="submit" value="Simpan Perubahan">
        <br><br>
        <a href="{{ route('mahasiswa.index') }}">Batal</a>
    </form>

@endsection