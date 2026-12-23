@extends('my_Layouts.weblayout')

@section('webContent')
<main id="main">
    <div class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Find a hospital</li>
                </ol>
            </nav>
            <h1>Find a vaccination point</h1>
            <p class="lead">Choose a partner hospital to view its details and request an appointment.</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <form method="GET" action="{{ route('find-hospital') }}" role="search" class="mb-4">
                <div class="row g-2">
                    <div class="col-sm">
                        <label for="hospital-search" class="visually-hidden">Search hospitals by name</label>
                        <input id="hospital-search" type="search" name="q" class="form-control"
                            value="{{ $search }}" maxlength="100"
                            placeholder="Search hospitals by name">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search" aria-hidden="true"></i> Search
                        </button>
                    </div>
                    @if ($search !== '')
                        <div class="col-auto">
                            <a href="{{ route('find-hospital') }}" class="btn btn-outline-secondary">Clear</a>
                        </div>
                    @endif
                </div>
            </form>
            <div class="row g-3">
                @forelse ($hospitals as $hospital)
                    <div class="col-md-6">
                        <article class="hospital-card">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                    <h2 class="hospital-name">
                                        <a href="{{ route('hospital-details', ['id' => $hospital->id]) }}">
                                            {{ $hospital->name }}
                                        </a>
                                    </h2>

                                    @if ($hospital->cost_model)
                                        <span class="status-badge status-neutral">{{ $hospital->cost_model }}</span>
                                    @endif
                                </div>

                                <p class="hospital-meta mb-0">
                                    <span>
                                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                        {{ $hospital->district ?: 'Location not provided' }}
                                    </span>
                                    @if ($hospital->address)
                                        <span>
                                            <i class="bi bi-signpost-2" aria-hidden="true"></i>
                                            {{ $hospital->address }}
                                        </span>
                                    @endif
                                </p>

                                <div class="small">
                                    <strong class="d-block mb-1">Vaccines available</strong>

                                    @if ($hospital->availableVaccineStocks->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($hospital->availableVaccineStocks as $stock)
                                                <span class="badge rounded-pill text-bg-light border fw-normal">
                                                    {{ $stock->vaccine->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">None currently in stock</span>
                                    @endif
                                </div>

                                <p class="small text-muted mb-0">
                                    <strong>Hours:</strong>
                                    {{ $hospital->service_hours ?: 'Please contact the hospital' }}
                                </p>

                                <div class="hospital-actions">
                                    <a class="btn btn-sm btn-primary"
                                    href="{{ route('hospital-details', ['id' => $hospital->id]) }}">
                                        Hospital details
                                    </a>

                                    @if ($hospital->phone)
                                        <a class="btn btn-sm btn-outline-primary"
                                        href="tel:{{ preg_replace('/[^0-9+]/', '', $hospital->phone) }}">
                                            <i class="bi bi-telephone" aria-hidden="true"></i>
                                            Call
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">
                            @if ($search !== '')
                                No active hospitals found matching “{{ $search }}”.
                            @else
                                No hospitals are currently available.
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</main>
@endsection
