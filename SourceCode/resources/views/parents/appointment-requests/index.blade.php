@extends('my_Layouts.parentlayout')

@section('title', 'Appointment request history | Hamdam Child Health Alliance')

@section('parentContent')
    <div class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('parent.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Appointment requests</li>
                </ol>
            </nav>
            <span class="eyebrow">Family account</span>
            <h1>Appointment request history</h1>
            <p class="lead">Review the status and decision notes for your appointment requests.</p>
        </div>
    </div>

    <section class="section pt-0">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                <h2 class="h4 mb-0">Your requests</h2>
                <a class="btn btn-primary" href="{{ route('find-hospital') }}">Find a hospital</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Child</th>
                                    <th>Hospital</th>
                                    <th>Vaccine</th>
                                    <th>Requested appointment</th>
                                    <th>Status</th>
                                    <th>Decision note</th>
                                    <th>Submitted</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requests as $appointmentRequest)
                                    @php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'denied' => 'danger',
                                        ][$appointmentRequest->status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $appointmentRequest->child?->name ?? $appointmentRequest->child_name ?? 'Not provided' }}
                                            <div class="small text-muted">Request #{{ $appointmentRequest->id }}</div>
                                        </td>
                                        <td>{{ $appointmentRequest->hospital?->name ?? 'Hospital unavailable' }}</td>
                                        <td>{{ $appointmentRequest->vaccine?->name ?? 'Vaccine unavailable' }}</td>
                                        <td>
                                            {{ $appointmentRequest->preferred_date->format('j M Y') }}
                                            <div class="small text-muted">{{ $appointmentRequest->preferred_time }}</div>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-{{ $statusClass }}">
                                                {{ ucfirst($appointmentRequest->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($appointmentRequest->status === 'denied')
                                                {{ $appointmentRequest->decision_note ?: 'No reason provided.' }}
                                            @elseif ($appointmentRequest->status === 'approved')
                                                {{ $appointmentRequest->decision_note ?: 'Appointment approved.' }}
                                            @else
                                                Awaiting review.
                                            @endif
                                        </td>
                                        <td>{{ $appointmentRequest->created_at->format('j M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            You haven’t submitted any appointment requests yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $requests->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection