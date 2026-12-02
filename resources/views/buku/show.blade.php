@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<h1 class="mb-3">Detail Buku</h1>
<p>Judul: {{ $buku->judul }}</p>
<p>Penulis: {{ $buku->penulis }}</p>
<p>Tahun: {{ $buku->tahun }}</p>
<p>Email Penerbit: {{ $buku->email_penerbit ?? '-' }}</p>
<p>ISBN: {{ $buku->isbn ?? '-' }}</p>
<a href="/buku" class="btn btn-secondary">Kembali</a>
@endsection