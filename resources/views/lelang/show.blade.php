@extends('layouts.guest')

@section('title', 'Detail Lelang')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-3">
                <a href="{{ route('lelang.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Lelang
                </a>
            </div>
            <livewire:lelang-detail :id="$id" />
        </div>
    </div>
@endsection
