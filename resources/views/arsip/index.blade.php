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

<h3>Data Arsip</h3>

<a href="{{ route('arsip.create') }}" class="btn btn-primary mb-3">
Tambah Arsip
</a>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nomor</th>
<th>Nama Arsip</th>
<th>Kategori</th>
<th>Tanggal</th>
<th>Status</th>
<th>Aksi</th>
</tr>

@foreach($arsip as $a)

<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $a->nomor_arsip }}</td>
<td>{{ $a->nama_arsip }}</td>
<td>{{ $a->kategori }}</td>
<td>{{ $a->tanggal_arsip }}</td>
<td>{{ $a->status }}</td>

<td>

<form action="{{ route('arsip.destroy',$a->id) }}" method="POST">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

@endsection
</body>
</html>