@extends('my_Layouts.weblayout')

@section('webContent')
<main id="main">
  <div class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Vaccination tracker</li>
        </ol>
      </nav>
      <h1>Your children's vaccination tracker</h1>
      <p class="lead">Review each child's vaccination record and planned appointment, then confirm the next steps with a health professional.</p>
    </div>
  </div>

  <section class="section pt-0" aria-labelledby="trackerLoginTitle">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="auth-panel h-100 d-flex flex-column">
            <span class="eyebrow">Vaccination tracker</span>
            <h2 id="trackerLoginTitle" class="h3">Sign in to view your child's tracker</h2>
            <p class="text-muted">Keep vaccination entries, notes and next steps in one place so you can review them before a visit.</p>
            <p class="small text-muted">Keep your family's vaccination records organized in one place.</p>
            <div class="d-flex flex-wrap gap-2 mt-auto pt-3">
              <a class="btn btn-primary" href="{{ route('login.parent') }}">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login
              </a>
              <a class="btn btn-outline-primary" href="{{ route('register.parent') }}">Create an account</a>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="auth-aside h-100">
            <h3 class="h5">What the tracker shows</h3>
            <ul class="auth-feature-list">
              <li>
                <span class="auth-feature-icon"><i class="bi bi-clipboard2-check" aria-hidden="true"></i></span>
                <div><strong>Recorded visits</strong><p class="small mb-0">See which vaccination entries are already on your child's card.</p></div>
              </li>
              <li>
                <span class="auth-feature-icon"><i class="bi bi-question-circle" aria-hidden="true"></i></span>
                <div><strong>Entries to confirm</strong><p class="small mb-0">Flag details that need checking with a qualified health professional.</p></div>
              </li>
              <li>
                <span class="auth-feature-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                <div><strong>Next visit planning</strong><p class="small mb-0">Keep the next appointment and any questions in view.</p></div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('partials.schedule-guide')
</main>
@endsection
