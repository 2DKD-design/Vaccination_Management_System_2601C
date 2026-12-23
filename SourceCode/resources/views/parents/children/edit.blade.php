@extends('my_Layouts.parentlayout')

@section('title', 'Edit child profile | Hamdam Child Health Alliance')

@section('parentContent')
    <div class="page-header">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('parent.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('parent.schedule') }}">Vaccination tracker</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit child profile</li>
                </ol>
            </nav>
            <span class="eyebrow">Child profile</span>
            <h1>Edit {{ $child->name }}</h1>
            <p class="lead">Update your child's details. Existing appointments and vaccination records will remain linked.</p>
        </div>
    </div>

    <section class="section pt-0">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('parent.children.update', $child) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Child's full name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control"
                                value="{{ old('name', $child->name) }}"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">Date of birth</label>
                            <input
                                id="date_of_birth"
                                name="date_of_birth"
                                type="date"
                                class="form-control"
                                value="{{ old('date_of_birth', $child->date_of_birth->format('Y-m-d')) }}"
                                max="{{ today()->toDateString() }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">Select gender</option>
                                <option value="female" @selected(old('gender', $child->gender) === 'female')>Female</option>
                                <option value="male" @selected(old('gender', $child->gender) === 'male')>Male</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="blood_group" class="form-label">Blood group</label>
                            <input
                                id="blood_group"
                                name="blood_group"
                                type="text"
                                class="form-control"
                                value="{{ old('blood_group', $child->blood_group) }}"
                                maxlength="20"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="birth_weight" class="form-label">Birth weight (kg)</label>
                            <input
                                id="birth_weight"
                                name="birth_weight"
                                type="number"
                                class="form-control"
                                value="{{ old('birth_weight', $child->birth_weight) }}"
                                min="0"
                                max="999.9"
                                step="0.1"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="place_of_birth" class="form-label">Place of birth</label>
                            <input
                                id="place_of_birth"
                                name="place_of_birth"
                                type="text"
                                class="form-control"
                                value="{{ old('place_of_birth', $child->place_of_birth) }}"
                                maxlength="255"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="medical_notes" class="form-label">Medical notes or allergies</label>
                            <textarea
                                id="medical_notes"
                                name="medical_notes"
                                class="form-control"
                                rows="4"
                                maxlength="2000"
                            >{{ old('medical_notes', $child->medical_notes) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Save changes</button>
                        <a href="{{ route('parent.schedule') }}" class="btn btn-outline-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection