@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Hospital Details</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title mb-1">Hospital Details</h2>
                <p class="text-muted">Read-only information for registered hospitals and their available stock.</p>

                @if (session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                <div class="mb-3">
                    <a class="btn btn-primary" href="{{ route('admin.hospitals.create') }}">
                        Add Hospital
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.hospitals.index') }}" role="search"
                    class="row g-2 align-items-end mb-3">
                    <div class="col-sm-6 col-md-4">
                        <label class="form-label" for="hospital_search">Search by hospital name or ID</label>
                        <input class="form-control" id="hospital_search" type="search" name="q"
                            value="{{ $search }}" maxlength="100"
                            placeholder="Enter a name or numeric ID">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                    @if ($search !== '')
                        <div class="col-auto">
                            <a class="btn btn-outline-secondary" href="{{ route('admin.hospitals.index') }}">Clear</a>
                        </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Hospital ID</th>
                                <th scope="col">Hospital</th>
                                <th scope="col">Facility / Location</th>
                                <th scope="col">Contact</th>
                                <th scope="col">Hours / Cost</th>
                                <th scope="col">Vaccines available</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hospitals as $hospital)
                                <tr>
                                    <th>{{ $hospital->id }}</th>
                                    <td>
                                        <strong>{{ $hospital->name }}</strong>
                                    </td>
                                    <td>
                                        {{ $hospital->facility_type ?: 'Type not provided' }}
                                        <span class="d-block small text-muted">
                                            {{ $hospital->district ?: 'District not provided' }}
                                        </span>
                                        <span class="d-block small text-muted">
                                            {{ $hospital->address ?: 'Address not provided' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($hospital->phone)
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $hospital->phone) }}">
                                                {{ $hospital->phone }}
                                            </a>
                                        @else
                                            <span class="text-muted">No phone provided</span>
                                        @endif

                                        @if ($hospital->email)
                                            <a class="d-block small" href="mailto:{{ $hospital->email }}">
                                                {{ $hospital->email }}
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <span>{{ $hospital->service_hours ?: 'Hours not provided' }}</span>
                                        <span class="d-block small text-muted">
                                            {{ $hospital->cost_model ?: 'Cost not provided' }}
                                        </span>
                                    </td>
                                    <td>
                                        @forelse ($hospital->availableVaccineStocks as $stock)
                                            <span class="badge rounded-pill text-bg-light border fw-normal mb-1">
                                                {{ $stock->vaccine->name }}
                                            </span>
                                        @empty
                                            <span class="text-muted">None currently in stock</span>
                                        @endforelse
                                    </td>
                                    <td>{{ ucfirst($hospital->status) }}</td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-primary mb-1"
                                        href="{{ route('admin.hospitals.edit', $hospital) }}">Edit</a>

                                        @if ($hospital->status === 'active')
                                            <form method="POST" action="{{ route('admin.hospitals.deactivate', $hospital) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-warning mb-1" type="submit">Deactivate</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.hospitals.activate', $hospital) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-success mb-1" type="submit">Activate</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.hospitals.destroy', $hospital) }}" class="d-inline"
                                            onsubmit="return confirm('Permanently delete this hospital, its login account, requests, appointments, and stock? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger mb-1" type="submit">Delete permanently</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">
                                        @if ($search !== '')
                                            No hospital found matching “{{ $search }}”.
                                        @else
                                            No hospitals have been registered.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $hospitals->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
