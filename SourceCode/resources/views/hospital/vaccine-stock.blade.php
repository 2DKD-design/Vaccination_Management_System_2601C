@extends('my_Layouts.hospitallayout')

@section('hospitalContent')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('hospital.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Vaccine Stock
                    </li>
                </ol>
            </div>
        </div>

        <div class="container-fluid mt-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h4 class="card-title mb-1">Vaccine Stock</h4>
                <p class="text-muted mb-0">Inventory recorded for your hospital. Status reflects available doses and expiry date.</p>
              </div><a href="#stock-editor" class="btn btn-sm btn-primary" data-open-stock>Add stock</a>
            </div>
            <div class="hp-toolbar"><input type="search" class="form-control" data-filter-text
                placeholder="Search by vaccine" aria-label="Search by vaccine"><select class="form-control hp-filter" data-filter-status aria-label="Filter by status">
                <option value="">All statuses</option>
                <option>Available</option>
                <option>Expiring soon</option>
                <option>Expired</option>
                <option>Out of stock</option>
            </select></div>
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <details id="stock-editor" class="mb-3">
              <summary class="btn btn-outline-primary mb-3">Add / update vaccine stock</summary>

                <form method="POST" action="{{ route('hospital.vaccine-stock.store') }}" class="border rounded p-3">
                    @csrf

                    <label for="vaccine_id" class="form-label">Vaccine</label>
                    <select id="vaccine_id" name="vaccine_id" class="form-control mb-3" required>
                        <option value="">Select a vaccine</option>
                        @foreach ($vaccines as $vaccine)
                            <option value="{{ $vaccine->id }}" @selected(old('vaccine_id') == $vaccine->id)>
                                {{ $vaccine->name }}
                            </option>
                        @endforeach
                    </select>

                    <label for="quantity" class="form-label">Total doses stocked</label>
                    <input id="quantity" type="number" name="quantity" min="0"
                        value="{{ old('quantity') }}" class="form-control mb-3" required>

                    <label for="expiration_date" class="form-label">Expiration date</label>
                    <input id="expiration_date" type="date" name="expiration_date"
                        value="{{ old('expiration_date') }}" min="{{ now()->toDateString() }}"
                        class="form-control mb-3">

                    <button type="submit" class="btn btn-primary">Save stock</button>
                </form>

            </details>
            <div class="table-responsive">
              <table class="table table-hover header-border verticle-middle mb-0" data-table>
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Vaccine</th>
                    <th>Total doses</th>
                    <th>Doses used</th>
                    <th>Available</th>
                    <th>Expiration</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                    @forelse ($stocks as $stock)
                        @php
                            $available = $stock->quantity - $stock->doses_used;
                            $expired = $stock->expiration_date?->lt(today()) ?? false;
                            $expiringSoon = $stock->expiration_date
                                && !$expired
                                && $stock->expiration_date->lte(today()->addDays(14));

                            if ($expired) {
                                $stockStatus = 'Expired';
                                $badgeClass = 'danger';
                            } elseif ($available <= 0) {
                                $stockStatus = 'Out of stock';
                                $badgeClass = 'secondary';
                            } elseif ($expiringSoon) {
                                $stockStatus = 'Expiring soon';
                                $badgeClass = 'warning';
                            } else {
                                $stockStatus = 'Available';
                                $badgeClass = 'success';
                            }
                        @endphp
                        <tr data-status-value="{{ $stockStatus }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $stock->vaccine->name }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ $stock->doses_used }}</td>
                            <td>{{ $available }}</td>
                            <td>{{ $stock->expiration_date?->format('Y-m-d') ?? 'Not set' }}</td>
                            <td>
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ $stockStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No stock recorded yet.</td></tr>
                    @endforelse
                </tbody>
              </table>
            </div>
            <p class="hp-empty text-muted" hidden>Nothing matches your search.</p>
            {{-- <div class="admin-pagination d-flex flex-wrap justify-content-between align-items-center mt-3"><span
                class="text-muted">Showing 1 to 7 of 7 entries</span>
              <nav aria-label="Table pagination">
                <ul class="pagination pagination-sm mb-0">
                  <li class="page-item disabled"><span class="page-link">Previous</span></li>
                  <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                  <li class="page-item disabled"><span class="page-link">Next</span></li>
                </ul>
              </nav>
            </div> --}}
          </div>
        </div>
      </div>
    </div>
@endsection
