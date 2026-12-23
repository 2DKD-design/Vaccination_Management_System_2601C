@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Vaccination Records</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title mb-1">Vaccination Records</h2>
                <p class="text-muted">Read-only records created by hospital staff.</p>

                <form method="GET" action="{{ route('admin.vaccination-records.index') }}" role="search"
                    class="row g-2 align-items-end mb-3">
                    <div class="col-sm-6 col-md-4">
                        <label class="form-label" for="child_id">Search by child ID</label>
                        <input class="form-control" id="child_id" type="number" min="1"
                            name="child_id" value="{{ request('child_id') }}"
                            placeholder="Enter child ID">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                    @if (request()->filled('child_id'))
                        <div class="col-auto">
                            <a class="btn btn-outline-secondary" href="{{ route('admin.vaccination-records.index') }}">Clear</a>
                        </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Child ID</th>
                                <th scope="col">Child / Parent</th>
                                <th scope="col">Vaccine</th>
                                <th scope="col">Hospital</th>
                                <th scope="col">Recorded date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr>
                                    <th>{{ $record->child->id }}</th>
                                    <td>
                                        <strong>{{ $record->child->name }}</strong>
                                        <span class="d-block small text-muted">
                                            Parent: {{ $record->child->parentProfile->user->name }}
                                        </span>
                                    </td>
                                    <td>{{ $record->vaccine->name }}</td>
                                    <td>{{ $record->hospital?->name ?? 'Hospital removed' }}</td>
                                    <td>{{ $record->recorded_on?->format('Y-m-d') ?? 'Not provided' }}</td>
                                    <td>{{ ucfirst($record->status) }}</td>
                                    <td>
                                        @if ($record->note)
                                            <details class="small">
                                                <summary class="text-primary">View note</summary>
                                                <div class="pt-1">{{ $record->note }}</div>
                                            </details>
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No vaccination records yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $records->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
