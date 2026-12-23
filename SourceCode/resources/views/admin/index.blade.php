@extends('my_Layouts.adminlayout')

@section('adminContent')

  <div class="content-body">
            <div class="row page-titles mx-0">
              <div class="col p-md-0">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item active"><a href="javascript:void(0)">Dashboard</a></li>
                </ol>
              </div>
            </div>

            <div class="container-fluid mt-3">
              <div class="row">
                <div class="col-lg-3 col-sm-6">
                  <div class="card gradient-1">
                    <div class="card-body">
                      <h3 class="card-title text-white">Parents</h3>
                      <div class="d-inline-block">
                        <h2 class="text-white">{{ $stats['parents'] }}</h2>
                        <p class="text-white mb-0">Registered parent profiles</p>
                      </div>
                      <span class="float-right display-5 opacity-5"><i class="fa fa-users"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <div class="card gradient-2">
                    <div class="card-body">
                      <h3 class="card-title text-white">Children</h3>
                      <div class="d-inline-block">
                        <h2 class="text-white">{{ $stats['children'] }}</h2>
                        <p class="text-white mb-0">Children profiles stored</p>
                      </div>
                      <span class="float-right display-5 opacity-5"><i class="fa fa-child"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <div class="card gradient-3">
                    <div class="card-body">
                      <h3 class="card-title text-white">Hospitals</h3>
                      <div class="d-inline-block">
                        <h2 class="text-white">{{ $stats['hospitals'] }}</h2>
                        <p class="text-white mb-0">Vaccination facilities</p>
                      </div>
                      <span class="float-right display-5 opacity-5"><i class="fa fa-hospital-o"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                  <div class="card gradient-4">
                    <div class="card-body">
                      <h3 class="card-title text-white">Pending Requests</h3>
                      <div class="d-inline-block">
                        <h2 class="text-white">{{ $stats['pendingRequests'] }}</h2>
                        <p class="text-white mb-0">Awaiting review</p>
                      </div>
                      <span class="float-right display-5 opacity-5"><i class="fa fa-clock-o"></i></span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-8">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                          <h4 class="card-title mb-1">Recent Appointment Requests</h4>
                          <p class="text-muted mb-0">Requests received from parents in Karachi.</p>
                        </div>
                        <a href="{{ route('admin.requests') }}" class="btn btn-sm btn-primary">View All</a>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-hover header-border verticle-middle mb-0">
                          <thead>
                            <tr><th>#</th><th>Parent</th><th>Child</th><th>Hospital</th><th>Appointment</th><th>Status</th></tr>
                          </thead>
                          <tbody>
                                @forelse ($recentRequests as $request)
                                    @php
                                        $statusTone = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'denied' => 'danger',
                                        ][$request->status] ?? 'secondary';
                                    @endphp
                                    <tr>
                                        <td><strong>R-{{ $request->id }}</strong></td>
                                        <td>{{ $request->parentProfile?->user?->name ?? 'Unknown parent' }}</td>
                                        <td>{{ $request->child?->name ?? $request->child_name ?? 'New child' }}</td>
                                        <td>{{ $request->hospital->name }}</td>
                                        <td>{{ $request->preferred_date->format('Y-m-d') }} · {{ $request->preferred_time }}</td>
                                        <td><span class="badge badge-{{ $statusTone }} px-2">{{ ucfirst($request->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">No appointment requests yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                      </div>
                <div class="admin-pagination d-flex flex-wrap justify-content-between align-items-center mt-3">
                  <span class="text-muted">Showing 1 to 5 of 5 entries</span>
                  <nav aria-label="Table pagination">
                    <ul class="pagination pagination-sm mb-0">
                      <li class="page-item disabled"><span class="page-link" aria-disabled="true">Previous</span></li>
                      <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                      <li class="page-item disabled"><span class="page-link" aria-disabled="true">Next</span></li>
                    </ul>
                  </nav>
                </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="card">
                    <div class="card-body">
                      <h4 class="card-title mb-1">Quick Links</h4>
                      <p class="text-muted">Admin lists used in this study project.</p>
                      <div class="list-group">
                      <a href="{{ route('admin.children.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Child profiles<i class="fa fa-angle-right text-muted"></i></a>
                      <a href="{{ route('admin.parents.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Parent details<i class="fa fa-angle-right text-muted"></i></a>
                      <a href="{{ route('admin.hospitals.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Hospital details<i class="fa fa-angle-right text-muted"></i></a>
                      <a href="{{ route('admin.vaccine-inventory') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Vaccine inventory<i class="fa fa-angle-right text-muted"></i></a>
                      <a href="{{ route('admin.requests') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Review requests<i class="fa fa-angle-right text-muted"></i></a>
                      <a href="{{ route('admin.bookings.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Booking details<i class="fa fa-angle-right text-muted"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                          <h4 class="card-title mb-1">Vaccine Stock Status</h4>
                          <p class="text-muted mb-0">Inventory shared by Karachi hospitals.</p>
                        </div>
                        <a href="{{ route('admin.vaccine-inventory') }}" class="btn btn-sm btn-primary">View Inventory</a>
                      </div>
                      <div class="table-responsive">
                        <table class="table table-hover header-border verticle-middle mb-0">
                          <thead>
                            <tr><th>Hospital</th><th>Vaccine</th><th>Quantity</th><th>Expiration Date</th><th>Status</th></tr>
                          </thead>
                          <tbody>
                                @forelse ($recentStocks as $stock)
                                    @php
                                        $remaining = max(0, $stock->quantity - $stock->doses_used);
                                        $available = $remaining > 0
                                            && (!$stock->expiration_date || $stock->expiration_date->greaterThanOrEqualTo(today()));
                                    @endphp
                                    <tr>
                                        <td>{{ $stock->hospital->name }}</td>
                                        <td>{{ $stock->vaccine->name }}</td>
                                        <td>{{ $remaining }}</td>
                                        <td>{{ $stock->expiration_date?->format('Y-m-d') ?? 'No expiry set' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $available ? 'success' : 'danger' }} px-2">
                                                {{ $available ? 'Available' : 'Unavailable' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">No hospital stock recorded.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- #/ container -->
    </div>

@endsection
