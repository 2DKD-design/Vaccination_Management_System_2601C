@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Child Profiles</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title mb-1">Child Profiles</h2>
                <p class="text-muted">Read-only profiles created after appointment requests are approved.</p>

                <form method="GET" action="{{ route('admin.children.index') }}" role="search"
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
                            <a class="btn btn-outline-secondary" href="{{ route('admin.children.index') }}">Clear</a>
                        </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Child ID</th>
                                <th scope="col">Child</th>
                                <th scope="col">Parent / Contact</th>
                                <th scope="col">Date of birth</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Profile details</th>
                                <th scope="col">Medical notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($children as $child)
                                <tr>
                                    <th>{{ $child->id }}</th>
                                    <td>
                                        <strong>{{ $child->name }}</strong>
                                    </td>
                                    <td>
                                        {{ $child->parentProfile?->user?->name ?? 'Unknown parent' }}
                                        <span class="d-block small text-muted">
                                            {{ $child->parentProfile?->phone ?? 'No phone provided' }}
                                        </span>
                                    </td>
                                    <td>{{ $child->date_of_birth->format('Y-m-d') }}</td>
                                    <td>{{ ucfirst($child->gender) }}</td>
                                    <td class="small">
                                        <span class="d-block">
                                            Blood group: {{ $child->blood_group ?: 'Not provided' }}
                                        </span>
                                        <span class="d-block">
                                            Birth weight: {{ $child->birth_weight ? $child->birth_weight . ' kg' : 'Not provided' }}
                                        </span>
                                        <span class="d-block">
                                            Place of birth: {{ $child->place_of_birth ?: 'Not provided' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($child->medical_notes)
                                            <details class="small">
                                                <summary class="text-primary">View notes</summary>
                                                <div class="pt-1">{{ $child->medical_notes }}</div>
                                            </details>
                                        @else
                                            <span class="text-muted">None</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No child profile found for ID... Profiles are created after request approval.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $children->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
