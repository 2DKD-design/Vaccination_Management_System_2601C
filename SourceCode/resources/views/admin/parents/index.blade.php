@extends('my_Layouts.adminlayout')

@section('adminContent')
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col p-md-0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" >Parent Details</li>
            </ol>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title mb-1">Parent Details</h2>
                <p class="text-muted">Read-only parent contact and account information.</p>

                <form method="GET" action="{{ route('admin.parents.index') }}" role="search"
                    class="row g-2 align-items-end mb-3">
                    <div class="col-sm-6 col-md-4">
                        <label class="form-label" for="parent_id">Search by parent ID</label>
                        <input class="form-control" id="parent_id" type="number" min="1"
                            name="parent_id" value="{{ request('parent_id') }}"
                            placeholder="Enter parent ID">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                    @if (request()->filled('parent_id'))
                        <div class="col-auto">
                            <a class="btn btn-outline-secondary" href="{{ route('admin.parents.index') }}">Clear</a>
                        </div>
                    @endif
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Parent ID</th>
                                <th scope="col">Parent</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">District</th>
                                <th scope="col">Address</th>
                                <th scope="col">Children</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($parents as $parent)
                                <tr>
                                    <th>{{ $parent->id }}</th>
                                    <td>{{ $parent->user->name }}</td>
                                    <td>{{ $parent->user->email }}</td>
                                    <td>{{ $parent->phone ?: 'Not provided' }}</td>
                                    <td>{{ $parent->district ?: 'Not provided' }}</td>
                                    <td>{{ $parent->address ?: 'Not provided' }}</td>
                                    <td>
                                        @if ($parent->children->isNotEmpty())
                                            <details>
                                                <summary>
                                                    {{ $parent->children_count }}
                                                    {{ $parent->children_count === 1 ? 'child' : 'children' }}
                                                </summary>
                                                <ul class="mb-0 mt-2 ps-3">
                                                    @foreach ($parent->children as $child)
                                                        <li>
                                                            <strong>{{ $child->name }}</strong>
                                                            <span class="text-muted">· Child ID:{{ $child->id }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </details>
                                        @else
                                            <span class="text-muted">No children</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No parent profile found for ID...</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $parents->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
