@extends('layouts.admin')

@section('title', 'Edit Paket Harga - Admin Rental PS')

@section('content')
@include('admin.packages.form', [
    'title' => 'Edit Paket Harga',
    'subtitle' => 'Perbarui paket harga rental PS.',
    'action' => route('admin.packages.update', $package->id),
    'method' => 'PUT',
    'package' => $package,
])
@endsection