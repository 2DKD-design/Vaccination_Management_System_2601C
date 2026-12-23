@extends('my_Layouts.weblayout')

@section('webContent')
<main id="main">
    <div class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('find-hospital') }}">Find a hospital</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hospital details</li>
                </ol>
            </nav>

            <p class="eyebrow mb-2">Partner hospital</p>
            <h1>{{ $hospital->name }}</h1>
            <p class="lead mb-0">
                {{ $hospital->district ? $hospital->district . ' District' : '' }}
                {{ $hospital->address ? ' · ' . $hospital->address : '' }}
            </p>
        </div>
    </div>

    <section class="section" aria-labelledby="hospitalDetailsTitle">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <section class="card h-100" aria-labelledby="hospitalDetailsTitle">
                    <div class="card-body">
                        <h2 class="h4 mb-3" id="hospitalDetailsTitle">Hospital information</h2>

                        <dl class="row g-3 mb-0">
                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <dt class="small text-muted">Facility type</dt>
                                    <dd class="mb-0">{{ $hospital->facility_type ?: 'Not provided' }}</dd>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <dt class="small text-muted">District</dt>
                                    <dd class="mb-0">{{ $hospital->district ?: 'Not provided' }}</dd>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <dt class="small text-muted">Address</dt>
                                    <dd class="mb-0">{{ $hospital->address ?: 'Not provided' }}</dd>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <dt class="small text-muted">Service hours</dt>
                                    <dd class="mb-0">{{ $hospital->service_hours ?: 'Please contact the hospital' }}</dd>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 border rounded h-100">
                                    <dt class="small text-muted">Cost model</dt>
                                    <dd class="mb-0">{{ $hospital->cost_model ?: 'Please contact the hospital' }}</dd>
                                </div>
                            </div>
                        </dl>
                        <div class="mt-4">
                            <h3 class="h5 mb-2">Vaccines available</h3>

                            @if ($hospital->availableVaccineStocks->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($hospital->availableVaccineStocks as $stock)
                                        <span class="badge rounded-pill text-bg-light border fw-normal">
                                            {{ $stock->vaccine->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="small text-muted mb-0">No vaccines are currently in stock.</p>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

            <aside class="col-lg-4">
                <section class="card h-100" aria-labelledby="hospitalContactTitle">
                    <div class="card-body">
                        <h2 class="h5 mb-3" id="hospitalContactTitle">Contact and next steps</h2>

                        @if ($hospital->phone)
                            <a class="btn btn-outline-primary w-100 mb-2"
                               href="tel:{{ preg_replace('/[^0-9+]/', '', $hospital->phone) }}">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                {{ $hospital->phone }}
                            </a>
                        @else
                            <p class="small text-muted">Phone number not provided.</p>
                        @endif

                        @if ($hospital->email)
                            <p class="small text-break mb-2">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                                <a href="mailto:{{ $hospital->email }}">{{ $hospital->email }}</a>
                            </p>
                        @endif

                        @if ($hospital->website)
                            <p class="small text-break mb-3">
                                <i class="bi bi-globe" aria-hidden="true"></i>
                                <a href="{{ $hospital->website }}" target="_blank" rel="noopener noreferrer">
                                    {{ $hospital->website }}
                                </a>
                            </p>
                        @endif

                        <a class="btn btn-primary w-100 mb-3"
                           href="{{ route('parent.appointment-requests.create', ['hospital' => $hospital->id]) }}">
                            <i class="bi bi-calendar-plus" aria-hidden="true"></i>
                            Request an appointment
                        </a>

                        <p class="small text-muted mb-0">
                            The hospital receives your booking after an admin approves your request.
                        </p>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</section>
</main>
@endsection
