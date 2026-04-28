@extends('layouts.app')

@section('content')

<div class="row">

    <!-- CARD 1 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                <h6 class="text-muted">Total Kendaraan</h6>
                <h2 class="fw-bold text-primary">{{ $kendaraan }}</h2>
                <div class="mt-2" style="height: 5px; background: #0d6efd; border-radius: 5px;"></div>
            </div>
        </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                <h6 class="text-muted">Sedang Parkir</h6>
                <h2 class="fw-bold text-success">{{ $parkir }}</h2>
                <div class="mt-2" style="height: 5px; background: #198754; border-radius: 5px;"></div>
            </div>
        </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body">
                <h6 class="text-muted">Total Pendapatan</h6>
                <h2 class="fw-bold text-warning">
                    Rp {{ number_format($uang, 0, ',', '.') }}
                </h2>
                <div class="mt-2" style="height: 5px; background: #ffc107; border-radius: 5px;"></div>
            </div>
        </div>
    </div>

</div>

@endsection