@extends('my_Layouts.parentlayout')

@section('title', 'Parent dashboard')

@php

   $upcoming = $children->flatMap(function ($child) {
    return $child->appointments
        ->where('status', 'scheduled')
        ->filter(fn ($appointment) => $appointment->appointment_date->greaterThanOrEqualTo(today()))
        ->map(fn ($appointment) => [
            'child' => $child->name,
            'child_id' => $child->id,
            'age' => $child->date_of_birth->age,
            'vaccine' => $appointment->vaccine->name,
            'date' => $appointment->appointment_date,
            'time' => $appointment->appointment_time,
            'hospital' => $appointment->hospital?->name ?? 'Hospital removed',
            'address' => $appointment->hospital?->address,
            'phone' => $appointment->hospital?->phone,
        ]);
})->sortBy('date')->values();
    $recentRecords = $children->flatMap(function ($child) {
    return $child->vaccinationRecords->map(fn ($record) => [
        'child' => $child,
        'record' => $record,
    ]);
})->sortByDesc(fn ($item) => $item['record']->recorded_on?->timestamp ?? 0)->take(10);
    $fmt = fn ($d) => \Carbon\Carbon::parse($d)->format('j M Y');
    $anchor = fn ($name, $id) => '#child-' . \Illuminate\Support\Str::slug($name . '-' . $id);
@endphp

@section('parentContent')
<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
      </ol>
    </nav>
    <span class="eyebrow">Parent dashboard</span>
    <h1>Welcome, {{ auth()->user()->name }}</h1>
    <p class="lead">Manage your family profile, vaccination records, and appointments in one place.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="icon-badge"><i class="bi bi-person-circle" aria-hidden="true"></i></div>
            <h2 class="h4">Your Profile</h2>
            <p class="text-muted">Manage account details for a parent or guardian.</p>
            <ul class="list-unstyled small mb-3">
              <li class="mb-2"><strong>Name:</strong> {{ auth()->user()->name }}</li>
              <li class="mb-2"><strong>District:</strong> {{ $parentProfile->district ?: 'Not provided' }}</li>
                <li class="mb-2"><strong>Address:</strong> {{ $parentProfile->address ?: 'Not provided' }}</li>
              <li class="mb-2"><strong>Account:</strong> Parent/guardian</li>
            </ul>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('parent.profile') }}">Edit Profile</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="icon-badge icon-badge--accent"><i class="bi bi-calendar2-check" aria-hidden="true"></i></div>
            <h2 class="h4">Vaccination tracker</h2>
            <p class="text-muted">Open the tracker to review vaccination records and plan upcoming visits.</p>
            <a class="btn btn-primary btn-sm" href="{{ route('parent.schedule') }}"><i class="bi bi-calendar3" aria-hidden="true"></i> Open schedule tracker</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="icon-badge icon-badge--sage"><i class="bi bi-hospital" aria-hidden="true"></i></div>
            <h2 class="h4">Find care nearby</h2>
            <p class="text-muted">View active partner hospitals and search for vaccines currently in stock.</p>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('find-hospital') }}"><i class="bi bi-geo-alt" aria-hidden="true"></i> Find a hospital</a>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-1">
      <div class="col-12">
        <div class="card" id="notifications">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h4 mb-1">Notifications</h2>
                        <p class="text-muted small mb-0">Appointment updates and vaccination reminders.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge text-bg-light border">{{ $unreadNotificationsCount }} unread</span>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('parent.appointment-requests.index') }}">
                            My Requests
                        </a>
                    </div>
                </div>

                <div class="list-group list-group-flush">
                    @forelse ($notifications as $notification)
                        @php($data = $notification->data)
                        <div class="list-group-item px-0">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <p class="mb-1">
                                        <strong>{{ $data['title'] ?? 'Account update' }}</strong>
                                    </p>
                                    <p class="small text-muted mb-1">{{ $data['message'] ?? 'You have a new update.' }}</p>
                                    <p class="small text-muted mb-0">
                                        {{ $notification->created_at->format('j M Y, g:i a') }}
                                    </p>
                                </div>
                                <div class="d-flex flex-column align-items-end gap-2">
                                    @if ($notification->read_at)
                                        <span class="badge text-bg-light border">Read</span>
                                    @else
                                        <span class="badge text-bg-primary">Unread</span>
                                        <form method="POST" action="{{ route('parent.notifications.read', $notification->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Mark as read</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            No notifications yet. Appointment updates and three-day reminders will appear here.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
      </div>
    </div>


<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card" id="recent-vaccinations">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h4 mb-1">Recent vaccinations</h2>
                        <p class="text-muted small mb-0">Vaccinations recorded for your children.</p>
                    </div>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('parent.schedule') }}">
                        Open vaccination tracker
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Child</th>
                                <th scope="col">Vaccine</th>
                                <th scope="col">Date</th>
                                <th scope="col">Hospital</th>
                                <th scope="col">Status</th>
                                <th scope="col">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach ($recentRecords as $item)
                                <tr>
                                    <td>{{ $item['child']->name }}</td>
                                    <td>{{ $item['record']->vaccine->name }}</td>
                                    <td>{{ $item['record']->recorded_on?->format('j M Y') ?? 'Not provided' }}</td>
                                    <td>{{ $item['record']->hospital?->name ?? 'Hospital removed' }}</td>
                                    <td><span class="status-badge status-neutral">{{ ucfirst($item['record']->status) }}</span></td>
                                    <td>{{ $item['record']->note ?: '—' }}</td>
                                </tr>
                            @endforeach

                            @if ($recentRecords->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No vaccinations have been recorded for your children yet.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="row g-4 mt-1">
      <div class="col-lg-8">
        <div class="card h-100">
          <div class="card-body">
            <h2 class="h4">Quick reminders</h2>
            <p class="text-muted small">Review upcoming steps for your children before each visit.</p>
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th scope="col">Child</th>
                    <th scope="col">Age</th>
                    <th scope="col">Next step</th>
                    <th scope="col">Suggested action</th>
                  </tr>
                </thead>
                <tbody>
                    @forelse ($upcoming as $n)
                        <tr>
                            <td>{{ $n['child'] }}</td>
                            <td>{{ $n['age'] }} years</td>
                            <td>{{ $n['vaccine'] }} appointment — {{ $fmt($n['date']) }}, {{ $n['time'] }}</td>
                            <td>
                                <a href="{{ route('parent.schedule') }}{{ $anchor($n['child'], $n['child_id']) }}">
                                    Open tracker
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No upcoming appointments.</td>
                        </tr>
                    @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card h-100">
          <div class="card-body">
            <h2 class="h4">Need help?</h2>
            <p class="text-muted">Contact a partner hospital using the details on its page, or explore support options.</p>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-primary" href="{{ route('find-hospital') }}">
                    <i class="bi bi-hospital" aria-hidden="true"></i> Find a hospital
                </a>
                <a class="btn btn-outline-accent" href="{{ route('donate') }}">
                    <i class="bi bi-heart" aria-hidden="true"></i> Support us
                </a>
            </div>
            <hr class="divider">
            <p class="small text-muted mb-0">Your family dashboard keeps records and appointments together.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
