@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Vaccine Inventory</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h2 class="h4 mb-1">Vaccine Inventory</h2>
                <p class="text-muted">Read-only stock reported by registered hospitals.</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-lg-6 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Available doses across hospitals</p>
                        <h3 class="mb-0">{{ number_format($totalAvailableDoses) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Vaccine types currently available</p>
                        <h3 class="mb-0">{{ $vaccineTotals->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h3 class="h5 card-title">Available doses by vaccine</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Vaccine</th>
                                <th scope="col">Description</th>
                                <th scope="col">Available doses across hospitals</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vaccineTotals as $total)
                                <tr>
                                    <td>{{ $total['name'] }}</td>
                                    <td>{{ $total['description'] ?: 'No description available.' }}</td>
                                    <td>{{ number_format($total['available_doses']) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No unexpired vaccine stock is currently available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="h5 card-title">Stock by hospital</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Hospital</th>
                                <th scope="col">Vaccine</th>
                                <th scope="col">Total quantity</th>
                                <th scope="col">Doses used</th>
                                <th scope="col">Remaining</th>
                                <th scope="col">Expiration</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($stocks as $stock)
                                @php
                                    $remaining = max(0, $stock->quantity - $stock->doses_used);
                                    $expired = $stock->expiration_date
                                        && $stock->expiration_date->isBefore(today());
                                    $status = $expired
                                        ? 'Expired'
                                        : ($remaining > 0 ? 'Available' : 'Unavailable');
                                    $statusTone = $expired
                                        ? 'warning'
                                        : ($remaining > 0 ? 'success' : 'danger');
                                @endphp
                                <tr>
                                    <td>{{ $stock->hospital->name }}</td>
                                    <td>{{ $stock->vaccine->name }}</td>
                                    <td>{{ number_format($stock->quantity) }}</td>
                                    <td>{{ number_format($stock->doses_used) }}</td>
                                    <td>{{ number_format($remaining) }}</td>
                                    <td>{{ $stock->expiration_date?->format('Y-m-d') ?? 'No expiry set' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $statusTone }} px-2">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No hospital stock has been recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    Available totals exclude depleted and expired stock. This page does not allow stock changes.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
