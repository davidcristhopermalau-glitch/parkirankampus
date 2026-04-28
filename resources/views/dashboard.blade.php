@extends('layouts.app')

@section('content')

<div class="row">

    <!-- CARD 1 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Kendaraan</h6>
                <h2 class="text-primary">{{ $kendaraan }}</h2>
            </div>
        </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h6 class="text-muted">Sedang Parkir</h6>
                <h2 class="text-success">{{ $parkir }}</h2>
            </div>
        </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Pendapatan</h6>
                <h2 class="text-warning">Rp {{ number_format($uang, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

</div>

@endsection