@extends('my_Layouts.hospitallayout')

@section('hospitalContent')
    <div class="content-body">
        <div class="row page-titles mx-0">
            <div class="col p-md-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('hospital.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('hospital.children') }}">Children</a>
                    </li>
                    <li class="breadcrumb-item active">Vaccination Records</li>
                </ol>
            </div>
        </div>

        <div class="container-fluid mt-3">
            <div class="row mb-3">
                <div class="col-xl-4 col-sm-6">
                    <div class="card admin-stat-card">
                        <div class="card-body">
                            <div>
                                <p class="admin-stat-label">Vaccination Records</p>
                                <h3 class="admin-stat-value">{{ $totalRecords }}</h3>
                            </div>
                            <span class="admin-stat-icon primary"><i class="fa fa-file-text-o"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6">
                    <div class="card admin-stat-card" style="border-left-color:#6fd96f">
                        <div class="card-body">
                            <div>
                                <p class="admin-stat-label">Children with Records</p>
                                <h3 class="admin-stat-value">{{ $childrenWithRecords }}</h3>
                            </div>
                            <span class="admin-stat-icon success"><i class="fa fa-child"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <h4 class="card-title mb-1">
                            @if ($selectedChild)
                                Vaccination History: {{ $selectedChild->name }}
                            @else
                                Vaccination Records
                            @endif
                        </h4>
                        <p class="text-muted mb-0">
                            @if ($selectedChild)
                                Complete recorded vaccination history, including doses given at other hospitals.
                            @else
                                Vaccination records recorded at this hospital.
                            @endif
                        </p>
                    </div>

                    <form method="GET" action="{{ route('hospital.children.vaccination-records') }}"
                        class="hp-toolbar mb-3">
                        @if ($childId)
                            <input type="hidden" name="child_id" value="{{ $childId }}">
                        @endif
                        <input
                            type="search"
                            name="q"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="Search by child, parent, or vaccine"
                            aria-label="Search by child, parent, or vaccine"
                        >
                        <button type="submit" class="btn btn-primary">Search</button>
                        @if ($search !== '')
                            <a
                                href="{{ route('hospital.children.vaccination-records', $childId ? ['child_id' => $childId] : []) }}"
                                class="btn btn-light"
                            >
                                Clear
                            </a>
                        @endif
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover header-border verticle-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Record ID</th>
                                    <th>Child</th>
                                    <th>Parent</th>
                                    <th>Vaccine</th>
                                    <th>Date Given</th>
                                    <th>Hospital</th>
                                    <th>Status</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($records as $record)
                                    <tr>
                                        <td>{{ $record->id }}</td>
                                        <td>{{ $record->child?->name ?? 'Child unavailable' }}</td>
                                        <td>{{ $record->child?->parentProfile?->user?->name ?? 'Not linked' }}</td>
                                        <td>{{ $record->vaccine?->name ?? 'Vaccine unavailable' }}</td>
                                        <td>{{ $record->recorded_on?->format('Y-m-d') ?? 'Not provided' }}</td>
                                        <td>{{ $record->hospital?->name ?? 'Hospital unavailable' }}</td>
                                        <td>
                                            <span class="badge badge-success px-2">
                                                {{ ucfirst($record->status ?? 'recorded') }}
                                            </span>
                                        </td>
                                        <td>{{ $record->note ?? 'None' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            @if ($search !== '')
                                                No vaccination records match your search.
                                            @elseif ($selectedChild)
                                                No vaccination records are available for this child yet.
                                            @else
                                                No vaccination records have been recorded at this hospital.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $records->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection