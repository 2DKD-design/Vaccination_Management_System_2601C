@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
  <div class="row page-titles mx-0">
    <div class="col p-md-0">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Booking Details</li>
      </ol>
    </div>
  </div>
<div class="container-fluid mt-3">
  <div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
      <h4 class="card-title">Booking Details</h4>
      <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary btn-sm">New Booking</a>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table table-hover verticle-middle mb-0">
        <thead>
        <tr>
            <th scope="col">Booking</th>
            <th scope="col">Child / Parent</th>
            <th scope="col">Hospital</th>
            <th scope="col">Vaccine</th>
            <th scope="col">Appointment</th>
            <th scope="col">Status</th>
            <th scope="col">Medical notes</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($appointments as $a)
            <tr>
                <td><strong>B-{{ $a->id }}</strong></td>
                <td>
                    <strong>{{ $a->child?->name ?? 'Child record unavailable' }}</strong>
                    <span class="d-block small text-muted">
                        Parent: {{ $a->child?->parentProfile?->user?->name ?? 'Parent unavailable' }}
                    </span>
                    <span class="d-block small text-muted">
                        DOB: {{ $a->child?->date_of_birth?->format('Y-m-d') ?? '—' }}
                    </span>
                </td>
                <td>{{ $a->hospital->name }}</td>
                <td>{{ $a->vaccine->name }}</td>
                <td class="text-nowrap">
                    {{ $a->appointment_date->format('Y-m-d') }}
                    <span class="d-block small text-muted">{{ $a->appointment_time }}</span>
                </td>
                <td>
                    <span class="badge text-bg-{{ $a->status === 'completed' ? 'success' : 'primary' }}">
                        {{ ucfirst($a->status) }}
                    </span>
                </td>
                <td>
                    @if ($a->child?->medical_notes)
                        <details class="small">
                            <summary class="text-primary">View note</summary>
                            <div class="pt-1">{{ $a->child->medical_notes }}</div>
                        </details>
                    @else
                        <span class="text-muted">None</span>
                    @endif
                </td>
                <td class="text-nowrap">
                    @if ($a->child)
                    <a href="{{ route('admin.bookings.edit', $a) }}" class="btn btn-sm btn-primary">Edit</a>
                    @endif
                    <form action="{{ route('admin.bookings.destroy', $a) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Delete this booking?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">No bookings yet.</td></tr>
        @endforelse
    </tbody>
      </table>
    </div>

    <div class="mt-3">{{ $appointments->links('pagination::bootstrap-5') }}</div>
  </div></div>
</div>
</div>
@endsection
