<x-auth-layout portal="hospital" title="Hospital Registration">
    <section class="container py-5">
        <h1>Hospital Registration</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.hospital.store') }}">
            @csrf

            <div class="mb-3">
                <label for="hospital_name" class="form-label">Hospital Name</label>
                <input id="hospital_name" name="hospital_name" type="text"
                       class="form-control" value="{{ old('hospital_name') }}" required>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Account Name</label>
                <input id="name" name="name" type="text"
                       class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email"
                       class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input id="phone" name="phone" type="text"
                       class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea id="address" name="address"
                          class="form-control" required>{{ old('address') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password"
                       type="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation"
                       type="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Create Hospital Account
            </button>
        </form>
    </section>
</x-auth-layout>
