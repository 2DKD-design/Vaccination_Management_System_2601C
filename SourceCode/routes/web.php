<?php
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\AdminAppointmentRequestController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminHospitalController;
use App\Http\Controllers\HospitalAppointmentController;
use App\Http\Controllers\HospitalRegistrationController;
use App\Http\Controllers\HospitalVaccineStockController;
use App\Http\Controllers\ParentAppointmentRequestController;
use App\Http\Controllers\ParentRegistrationController;
use App\Http\Controllers\ParentChildController;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\HospitalVaccineStock;
use App\Models\ParentProfile;
use App\Models\User;
use App\Models\VaccinationRecord;
use App\Models\Vaccine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('website.index');
})->name('home');
Route::get('/about', function () {
    return view('website.about');
})->name('about');
Route::get('/donate', function () {
    return view('website.donate');
})->name('donate');
Route::get('/find-hospital', function (Request $request) {
    $validated = $request->validate([
        'q' => ['nullable', 'string', 'max:100'],
    ]);

    $search = trim($validated['q'] ?? '');

    $hospitals = Hospital::where('status', 'active')
    ->when($search !== '', function ($query) use ($search) {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhereHas('availableVaccineStocks.vaccine', function ($vaccineQuery) use ($search) {
                    $vaccineQuery->where('name', 'like', '%' . $search . '%');
                });
        });
    })
    ->with('availableVaccineStocks.vaccine')
    ->orderBy('name')
    ->get();

    return view('website.find-hospital', [
        'hospitals' => $hospitals,
        'search' => $search,
    ]);
})->name('find-hospital');
Route::get('/hospital-details', function (Request $request) {
    $id = $request->query('id');
    abort_unless($id, 404, 'Hospital not found.');

    $hospital = Hospital::where('status', 'active')
    ->with('availableVaccineStocks.vaccine')
    ->findOrFail($id);

    return view('website.hospital-details', ['hospital' => $hospital]);
})->name('hospital-details');
Route::get('/hospitals', function () {
    return view('website.hospitals');
})->name('hospitals');
Route::get('/register/hospital', [HospitalRegistrationController::class, 'create'
])->name('register.hospital');
Route::get('/vaccination-schedule', function (Request $request) {
    if ($request->user()?->role === User::ROLE_PARENT) {
        return redirect()->route('parent.schedule');
    }
    return view('website.vaccination-schedule');
})->name('schedule');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', function (Request $request) {
    return match ($request->user()->role) {
        User::ROLE_HOSPITAL => redirect()->route('hospital.dashboard'),
        User::ROLE_ADMIN => redirect('/admin/dashboard'),
        default => redirect()->route('parent.dashboard'),
    };
})->name('dashboard');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'parent.role',
])->group(function () {
    Route::get('/parent/dashboard', function (Request $request) {
    $parentProfile = $request->user()->parentProfile;
    abort_unless($parentProfile, 403, 'Parent profile not found.');

    $children = $parentProfile->children()
        ->with([
            'appointments.hospital',
            'appointments.vaccine',
            'vaccinationRecords.vaccine',
            'vaccinationRecords.hospital',
        ])
        ->orderBy('name')
        ->get();

    $notifications = $request->user()->notifications()
    ->latest()
    ->limit(10)
    ->get();

    $unreadNotificationsCount = $request->user()->unreadNotifications()->count();

    return view('parents.dashboard', compact(
    'parentProfile',
    'children',
    'notifications',
    'unreadNotificationsCount'
    ));
    })->name('parent.dashboard');
    Route::get('/parent/profile', [ParentProfileController::class, 'edit'])
    ->name('parent.profile');
    Route::get('/parent/children/{child}/edit', [ParentChildController::class, 'edit'])
    ->name('parent.children.edit');

    Route::put('/parent/children/{child}', [ParentChildController::class, 'update'])
    ->name('parent.children.update');
    Route::delete('/parent/children/{child}', [ParentChildController::class, 'destroy'])
    ->name('parent.children.destroy');
    Route::put('/parent/profile', [ParentProfileController::class, 'update'])
        ->name('parent.profile.update');
    Route::get('/parent/schedule', function (Request $request) {
    $parentProfile = $request->user()->parentProfile;
    abort_unless($parentProfile, 403, 'Parent profile not found.');

    $children = $parentProfile->children()
        ->with([
            'appointments.hospital',
            'appointments.vaccine',
            'vaccinationRecords.vaccine',
            'vaccinationRecords.hospital',
        ])
        ->orderBy('name')
        ->get();

    return view('parents.schedule', compact('children'));
    })->name('parent.schedule');
    Route::post('/parent/appointment-requests', [ParentAppointmentRequestController::class, 'store'])
    ->name('parent.appointment-requests.store');
    Route::get('/parent/appointment-requests/create', [ParentAppointmentRequestController::class, 'create'])
    ->name('parent.appointment-requests.create');
    Route::get('/parent/appointment-requests', [ParentAppointmentRequestController::class, 'index'])
    ->name('parent.appointment-requests.index');
    Route::post('/parent/notifications/{notification}/read', function (Request $request, string $notification) {
    $request->user()
        ->notifications()
        ->findOrFail($notification)
        ->markAsRead();

    return redirect()->to(route('parent.dashboard') . '#notifications');    
    })->name('parent.notifications.read');
});

Route::middleware('guest')->group(function () {
    Route::get('/register/parent', [ParentRegistrationController::class, 'create'])
        ->name('register.parent');

    Route::post('/register/parent', [ParentRegistrationController::class, 'store'])
        ->name('register.parent.store');

    Route::post('/register/hospital', [HospitalRegistrationController::class, 'store'])
        ->name('register.hospital.store');

    Route::get('/login/parent', fn () => view('auth.parent-login'))
        ->name('login.parent');

    Route::get('/login.html', fn () => redirect()->route('login.parent'));

    Route::get('/login/hospital', fn () => view('auth.hospital-login'))
        ->name('login.hospital');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'hospital.role',
])->group(function () {
    Route::get('/hospital/dashboard', function (Request $request) {
        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a facility.');

        $today = today();
        $windowEnd = $today->copy()->addDays(14);

        $upcomingQuery = Appointment::where('hospital_id', $hospitalId)
            ->where('status', 'scheduled')
            ->whereBetween('appointment_date', [$today, $windowEnd]);

        $upcomingAppointmentsCount = (clone $upcomingQuery)->count();

        $upcomingBookings = (clone $upcomingQuery)
            ->with(['child.parentProfile.user', 'vaccine'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(5)
            ->get();

        $pendingRequestsCount = AppointmentRequest::where('hospital_id', $hospitalId)
            ->where('status', 'pending')
            ->count();

        $availableStocks = HospitalVaccineStock::where('hospital_id', $hospitalId)
            ->where(function ($query) use ($today) {
                $query->whereNull('expiration_date')
                    ->orWhereDate('expiration_date', '>=', $today);
            })
            ->get()
            ->filter(fn ($stock) => $stock->quantity > $stock->doses_used);

        $totalAvailableDoses = $availableStocks->sum(
            fn ($stock) => $stock->quantity - $stock->doses_used
        );
        $availableVaccineCount = $availableStocks->pluck('vaccine_id')->unique()->count();

        $stockAlertQuery = HospitalVaccineStock::where('hospital_id', $hospitalId)
            ->whereColumn('quantity', '>', 'doses_used')
            ->whereNotNull('expiration_date')
            ->where(function ($query) use ($today, $windowEnd) {
                $query->whereDate('expiration_date', '<', $today)
                    ->orWhereBetween('expiration_date', [$today, $windowEnd]);
            });

        $stockAlertCount = (clone $stockAlertQuery)->count();
        $stockAlerts = (clone $stockAlertQuery)
            ->with('vaccine')
            ->orderBy('expiration_date')
            ->limit(5)
            ->get();

        return view('hospital.index', compact(
            'upcomingAppointmentsCount',
            'upcomingBookings',
            'pendingRequestsCount',
            'totalAvailableDoses',
            'availableVaccineCount',
            'stockAlertCount',
            'stockAlerts'
        ));
    })->name('hospital.dashboard');

    Route::get('/hospital/bookings', function (Request $request) {
    $appointments = Appointment::with('child.parentProfile.user', 'hospital', 'vaccine')
        ->where('hospital_id', $request->user()->hospital_id)
        ->orderBy('appointment_date')
        ->orderBy('appointment_time')
        ->paginate(10);

    return view('hospital.bookings', compact('appointments'));
    })->name('hospital.bookings');

    Route::get('/hospital/vaccine-stock', [HospitalVaccineStockController::class, 'index'])
    ->name('hospital.vaccine-stock');

    Route::post('/hospital/vaccine-stock', [HospitalVaccineStockController::class, 'store'])
    ->name('hospital.vaccine-stock.store');

    Route::get('/hospital/children', function (Request $request) {
        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a facility.');

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');

        $children = Child::whereHas('appointments', function ($query) use ($hospitalId) {
                $query->where('hospital_id', $hospitalId);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhereHas('parentProfile.user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%');
                        });

                    if (ctype_digit($search)) {
                        $query->orWhere('id', (int) $search);
                    }
                });
            })
            ->with([
                'parentProfile.user',
                'appointments' => function ($query) use ($hospitalId) {
                    $query->where('hospital_id', $hospitalId)
                        ->where('status', 'scheduled')
                        ->whereDate('appointment_date', '>=', today())
                        ->with('vaccine')
                        ->orderBy('appointment_date')
                        ->orderBy('appointment_time');
                },
            ])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('hospital.children', compact('children', 'search'));
    })->name('hospital.children');

    Route::get('/hospital/children/vaccination-records', function (Request $request) {
        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a facility.');

        $validated = $request->validate([
            'child_id' => ['nullable', 'integer', 'min:1'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $childId = $validated['child_id'] ?? null;
        $search = trim($validated['q'] ?? '');
        $selectedChild = null;

        if ($childId) {
            $selectedChild = Child::whereKey($childId)
                ->whereHas('appointments', function ($query) use ($hospitalId) {
                    $query->where('hospital_id', $hospitalId);
                })
                ->with('parentProfile.user')
                ->firstOrFail();

            $recordsQuery = VaccinationRecord::where('child_id', $selectedChild->id);
        } else {
            $recordsQuery = VaccinationRecord::where('hospital_id', $hospitalId);
        }

        $records = (clone $recordsQuery)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('child', function ($childQuery) use ($search) {
                        $childQuery->where('name', 'like', '%' . $search . '%');
                    })->orWhereHas('child.parentProfile.user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    })->orWhereHas('vaccine', function ($vaccineQuery) use ($search) {
                        $vaccineQuery->where('name', 'like', '%' . $search . '%');
                    });
                });
            })
            ->with(['child.parentProfile.user', 'vaccine', 'hospital', 'appointment'])
            ->orderByDesc('recorded_on')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $totalRecords = (clone $recordsQuery)->count();
        $childrenWithRecords = (clone $recordsQuery)->distinct()->count('child_id');

        return view('hospital.vaccination-records', compact(
            'records',
            'childId',
            'selectedChild',
            'search',
            'totalRecords',
            'childrenWithRecords'
        ));
    })->name('hospital.children.vaccination-records');

    Route::patch(
    '/hospital/bookings/{appointment}/vaccinated',
    [HospitalAppointmentController::class, 'recordVaccination']
    )->name('hospital.bookings.vaccinate');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin.role',
])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
    return view('admin.index', [
        'stats' => [
            'parents' => ParentProfile::count(),
            'children' => Child::count(),
            'hospitals' => Hospital::where('status', 'active')->count(),
            'pendingRequests' => AppointmentRequest::where('status', 'pending')->count(),
        ],
        'recentRequests' => AppointmentRequest::with([
            'parentProfile.user',
            'child',
            'hospital',
            'vaccine',
        ])->latest()->limit(5)->get(),
        'recentStocks' => HospitalVaccineStock::with([
            'hospital',
            'vaccine',
        ])->latest()->limit(5)->get(),
    ]);
    })->name('admin.dashboard');
    Route::get('/requests', [AdminAppointmentRequestController::class, 'index'])->name('admin.requests');
    Route::patch('/requests/{appointmentRequest}/approve', [AdminAppointmentRequestController::class, 'approve'])->name('admin.requests.approve');
    Route::patch('/requests/{appointmentRequest}/deny', [AdminAppointmentRequestController::class, 'deny'])->name('admin.requests.deny');
    Route::resource('bookings', AdminBookingController::class)
    ->except('show')
    ->parameters(['bookings' => 'appointment'])
    ->names('admin.bookings');

    Route::get('/vaccine-inventory', function () {
    $stocks = HospitalVaccineStock::with(['hospital', 'vaccine'])
        ->orderBy('hospital_id')
        ->orderBy('vaccine_id')
        ->get();

    $availableStocks = $stocks->filter(function ($stock) {
        return $stock->quantity > $stock->doses_used
            && (!$stock->expiration_date || $stock->expiration_date->greaterThanOrEqualTo(today()));
    });

    $totalAvailableDoses = $availableStocks->sum(
        fn ($stock) => $stock->quantity - $stock->doses_used
    );

    $vaccineTotals = Vaccine::orderBy('name')->get()->map(function ($vaccine) use ($availableStocks) {
        $availableDoses = $availableStocks
            ->where('vaccine_id', $vaccine->id)
            ->sum(fn ($stock) => $stock->quantity - $stock->doses_used);

        return [
            'name' => $vaccine->name,
            'description' => $vaccine->description,
            'available_doses' => $availableDoses,
        ];
    });

    return view('admin.vaccine-inventory', compact(
        'stocks',
        'totalAvailableDoses',
        'vaccineTotals'
    ));
    })->name('admin.vaccine-inventory');
    Route::get('/children', function (Request $request) {
        $validated = $request->validate([
            'child_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $childId = $validated['child_id'] ?? null;

        $children = Child::with('parentProfile.user')
            ->when($childId, fn ($query) => $query->whereKey($childId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.children.index', compact('children'));
    })->name('admin.children.index');
    Route::get('/parents', function (Request $request) {
    $validated = $request->validate([
        'parent_id' => ['nullable', 'integer', 'min:1'],
    ]);

    $parentId = $validated['parent_id'] ?? null;

    $parents = ParentProfile::with([
            'user',
            'children' => fn ($query) => $query->orderBy('name'),
        ])
        ->withCount('children')
        ->when($parentId, fn ($query) => $query->whereKey($parentId))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.parents.index', compact('parents'));
    })->name('admin.parents.index');
    Route::get('/vaccination-records', function (Request $request) {
    $validated = $request->validate([
        'child_id' => ['nullable', 'integer', 'min:1'],
    ]);

    $childId = $validated['child_id'] ?? null;

    $records = VaccinationRecord::with([
            'child.parentProfile.user',
            'vaccine',
            'hospital',
        ])
        ->when($childId, fn ($query) => $query->where('child_id', $childId))
        ->latest('recorded_on')
        ->paginate(10)
        ->withQueryString();

    return view('admin.vaccination-records.index', compact('records'));
    })->name('admin.vaccination-records.index');
    Route::patch('/hospitals/{hospital}/activate', [AdminHospitalController::class, 'activate'])
    ->name('admin.hospitals.activate');

    Route::patch('/hospitals/{hospital}/deactivate', [AdminHospitalController::class, 'deactivate'])
        ->name('admin.hospitals.deactivate');

    Route::resource('hospitals', AdminHospitalController::class)
        ->except('show')
        ->names('admin.hospitals');
});
