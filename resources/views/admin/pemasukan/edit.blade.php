@extends('layouts.master')

@section('title', $pengaturan->nama_aplikasi . ' | Ubah Pemasukan')
@section('content')
<div class="container-fluid">

    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pemasukan.index') }}">Pemasukan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ubah</li>
        </ol>
    </nav>

    <h1 class="h3 mb-4 text-gray-800">Ubah Pemasukan</h1>

    <form action="{{ route('admin.pemasukan.update', $pemasukan->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.pemasukan._form')
    </form>

</div>
@endsection