@extends('layouts.app')
@section('title', 'Komitkami | Detail Laporan Material Diluar Spesifikasi')

@section('content')
    @include('inventory.pengecekan-material.partials.form-nonspesifikasi', ['laporan' => $laporan])
@endsection
