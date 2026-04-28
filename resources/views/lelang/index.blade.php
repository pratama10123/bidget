@extends('layouts.guest')

@section('title', 'Lelang Online')



@section('content')
<div class="row justify-content-center">
    <div class="col-12">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold">Sistem Lelang Online</h1>
            <p class="lead text-muted">Ikuti lelang barang-barang terbaik dengan harga menarik</p>
        </div>
        <livewire:lelang-list />
    </div>
</div>
@endsection
