@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
  <div class="row page-titles mx-0">
    <div class="col p-md-0">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Review Appointment Requests</li>
      </ol>
    </div>
  </div>

  <div class="container-fluid mt-3">
    <div class="row mb-3">
      @foreach ([
          ['Total Requests', $counts->sum(), 'primary', 'fa-envelope', null],
          ['Pending', $counts->get('pending', 0), 'warning', 'fa-clock-o', '#f29d56'],
          ['Approved', $counts->get('approved', 0), 'success', 'fa-check', '#6fd96f'],
          ['Denied', $counts->get('denied', 0), 'danger', 'fa-times', '#ff5e5e'],
      ] as [$label, $value, $tone, $icon, $border])
        <div class="col-xl-3 col-sm-6">
          <div class="card admin-stat-card" @if ($border) style="border-left-color:{{ $border }}" @endif>
            <div class="card-body">
              <div><p class="admin-stat-label">{{ $label }}</p><h3 class="admin-stat-value">{{ $value }}</h3></div>
              <span class="admin-stat-icon {{ $tone }}"><i class="fa {{ $icon }}"></i></span>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="card">
      <div class="card-body">
        <h4 class="card-title mb-1">Review Appointment Requests</h4>
        <p class="text-muted">Approve or deny requests received from parents.</p>

        @if (session('status'))
          <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-hover header-border verticle-middle mb-0">
            <thead>
              <tr>
                <th>#</th><th>Parent</th><th>Phone Number</th><th>Child</th><th>Child Date of Birth</th><th>Hospital</th>
                <th>Vaccine</th><th>Appointment</th><th>Received</th><th>Status</th><th>Decision Note</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($requests as $r)
                <tr>
                  <td><strong>R-{{ $r->id }}</strong></td>
                  <td>{{ $r->parentProfile->user->name }}</td>
                  <td>{{ $r->parentProfile->phone }}</td>
                  <td>{{ $r->child?->name ?? $r->child_name }}</td>
                  <td>{{ $r->child ? \Illuminate\Support\Carbon::parse($r->child->date_of_birth)->format('Y-m-d') : $r->child_date_of_birth?->format('Y-m-d') }}</td>
                  <td>{{ $r->hospital->name }}</td>
                  <td>{{ $r->vaccine->name }}</td>
                  <td>{{ $r->preferred_date->format('Y-m-d') }}<br><span class="text-muted">{{ $r->preferred_time }}</span></td>
                  <td>{{ $r->created_at->format('Y-m-d') }}</td>
                  <td>
                    <span class="badge px-2 badge-{{ ['pending' => 'warning', 'approved' => 'success', 'denied' => 'danger'][$r->status] }}">{{ ucfirst($r->status) }}</span>
                  </td>
                  <td>
                    @if ($r->status === 'pending')
                      <span class="text-muted">Awaiting review</span>
                    @elseif ($r->status === 'approved')
                      Appointment booked
                    @else
                      {{ $r->decision_note }}
                    @endif
                  </td>
                  <td>
                    @if ($r->status === 'pending')
                      <form method="POST" action="{{ route('admin.requests.approve', $r) }}" class="mb-2">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                      </form>
                      <form method="POST" action="{{ route('admin.requests.deny', $r) }}" class="d-flex gap-1">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="decision_note" class="form-control form-control-sm" placeholder="Reason" aria-label="Reason for denying R-{{ $r->id }}" maxlength="255" required style="min-width:140px">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Deny</button>
                      </form>
                    @else
                      <span class="text-muted">Reviewed</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="12" class="text-center text-muted">No requests yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">{{ $requests->links('pagination::bootstrap-5') }}</div>
        <p class="text-muted mt-3 mb-0"><i class="fa fa-info-circle"></i> Approved requests create the child profile and appointment. Denied requests keep the reason for the parent.</p>
      </div>
    </div>
  </div>
</div>
@endsection
