@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mb-4">
        <div class="p-4 bg-light rounded-3 border col-md-8 col-lg-5">
            <div class="mb-3">
                <label class="form-label text-muted mb-0">Nama</label>
                <div class="fs-5">{{ Auth::user()->name }}</div>
            </div>
            <div class="mb-0">
                <label class="form-label text-muted mb-0">Email</label>
                <div class="fs-5">{{ Auth::user()->email }}</div>
            </div>
        </div>
    </div>
@endsection
