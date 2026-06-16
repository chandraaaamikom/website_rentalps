@extends('layouts.admin')

@section('title', 'Tambah Paket Harga - Admin Rental PS')

@section('content')
@include('admin.packages.form', [
    'title' => 'Tambah Paket Harga',
    'subtitle' => 'Buat paket harga baru untuk tampil di form booking user.',
    'action' => route('admin.packages.store'),
    'method' => 'POST',
    'package' => null,
])
@endsection