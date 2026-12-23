@extends('my_Layouts.adminlayout')

@section('adminContent')
@php($editing = $appointment->exists)
<div class="content-body">
  <div class="row page-titles mx-0">
    <div class="col p-md-0">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Booking Details</a></li>
        <li class="breadcrumb-item active">{{ $editing ? 'Edit Booking' : 'New Booking' }}</li>
      </ol>
    </div>
  </div>
<div class="container-fluid mt-3">
  <div class="card"><div class="card-body">
    <h4 class="card-title">{{ $editing ? 'Edit Booking' : 'New Booking' }}</h4>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
      </div>
    @endif

    <form method="POST" action="{{ $editing ? route('admin.bookings.update', $appointment) : route('admin.bookings.store') }}">
      @csrf
      @if ($editing)
        @method('PUT')
        <p>Child: <strong>{{ $appointment->child->name }}</strong><br>
           Parent: <strong>{{ $appointment->child->parentProfile->user->name }}</strong></p>
      @else
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="parent">Parent *</label>
                    <select class="form-select" id="parent" name="parent_profile_id" required>
                        <option value="">Please select</option>
                        @foreach ($parents as $p)
                            <option value="{{ $p->id }}" @selected(old('parent_profile_id') == $p->id)>
                                {{ $p->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="child">Child</label>
                    <select class="form-select" id="child" name="child_id">
                        <option value="">+ New child</option>
                        @foreach ($children as $c)
                            <option value="{{ $c->id }}" data-parent="{{ $c->parent_profile_id }}"
                                    @selected(old('child_id') == $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <fieldset id="new-child" class="border rounded p-3 mt-3">
                <legend class="h6">New child details</legend>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="child_name">Child Name *</label>
                        <input class="form-control" id="child_name" name="child_name"
                            value="{{ old('child_name') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="child_date_of_birth">Date of Birth *</label>
                        <input type="date" class="form-control" id="child_date_of_birth"
                            name="child_date_of_birth" value="{{ old('child_date_of_birth') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="child_gender">Gender *</label>
                        <select class="form-select" id="child_gender" name="child_gender">
                            <option value="">Please select</option>
                            <option value="male" @selected(old('child_gender') === 'male')>Male</option>
                            <option value="female" @selected(old('child_gender') === 'female')>Female</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="child_medical_notes">Medical Notes / Allergies</label>
                        <textarea class="form-control" id="child_medical_notes"
                                name="child_medical_notes" rows="3">{{ old('child_medical_notes') }}</textarea>
                    </div>
                </div>
            </fieldset>
        @endif

        <div class="row g-3">
            @foreach (['hospital_id' => ['Hospital', $hospitals], 'vaccine_id' => ['Vaccine', $vaccines]] as $field => [$label, $options])
                <div class="col-md-6">
                    <label class="form-label" for="{{ $field }}">{{ $label }} *</label>
                    <select class="form-select" id="{{ $field }}" name="{{ $field }}" required>
                        <option value="">Please select</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" @selected(old($field, $appointment->$field) == $option->id)>
                                {{ $option->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            <div class="col-md-6">
                <label class="form-label" for="appointment_date">Appointment Date *</label>
                <input type="date" class="form-control" id="appointment_date" name="appointment_date"
                    value="{{ old('appointment_date', $appointment->appointment_date?->format('Y-m-d')) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="appointment_time">Appointment Time *</label>
                <input type="time" class="form-control" id="appointment_time" name="appointment_time"
                    value="{{ old('appointment_time', $appointment->appointment_time) }}" required>
            </div>
        </div>


      <button class="btn btn-primary">Save Booking</button>
      <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
  </div></div>
</div>

@unless ($editing)
<script>
  const parent = document.getElementById('parent');
  const child = document.getElementById('child');
  const fields = document.getElementById('new-child');

  function sync() {
    for (const o of child.options) {
      if (o.value) o.hidden = o.disabled = o.dataset.parent !== parent.value;
    }
    if (child.selectedOptions[0].disabled) child.value = '';
    fields.hidden = fields.disabled = child.value !== '';
  }

  parent.addEventListener('change', sync);
  child.addEventListener('change', sync);
  sync();
</script>
@endunless
</div>
@endsection
