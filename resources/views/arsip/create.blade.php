<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')

<div class="container">

<h3>Tambah Arsip</h3>

<form action="{{ route('arsip.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Nomor Arsip</label>
<input type="text" name="nomor_arsip" class="form-control">
</div>

<div class="mb-3">
<label>Nama Arsip</label>
<input type="text" name="nama_arsip" class="form-control">
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text" name="kategori" class="form-control">
</div>

<div class="mb-3">
<label>Tanggal Arsip</label>
<input type="date" name="tanggal_arsip" class="form-control">
</div>

<div class="mb-3">
<label>Masa Retensi (tahun)</label>
<input type="number" name="masa_retensi" class="form-control">
</div>

<div class="mb-3">
<label>Lokasi Arsip</label>
<input type="text" name="lokasi" class="form-control">
</div>

<button class="btn btn-success">
Simpan
</button>

</form>

</div>

@endsection
</body>
</html>