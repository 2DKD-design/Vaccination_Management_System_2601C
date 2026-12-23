@extends('my_Layouts.weblayout')

@section('webContent')
  <main id="main">
    <div class="page-header">
      <div class="container">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Vaccination tracker</li>
          </ol>
        </nav>
        <h1>Your children's vaccination tracker</h1>
        <p class="lead">Review each child's vaccination record and planned appointment, then confirm the next steps with
          a health professional.</p>
      </div>
    </div>

    <section class="section pt-0" aria-labelledby="trackerTitle" data-auth-visible="logged-in">
      <div class="container">
        <div class="d-flex justify-content-between my-4">
          <div class="d-flex flex-column justify-content-between align-items-start mb-4">
            <span class="eyebrow">Family account</span>
            <h2 id="trackerTitle" class="mb-1">Your children</h2>
            <p class="text-muted mb-0">Profiles, vaccination records and planned appointments for your children.</p>
          </div>
          <div class="d-flex align-items-center justify-content-center gap-2">
            <a class="btn btn-outline-primary" href="add-child.html">
              <i class="bi bi-plus-lg" aria-hidden="true"></i> Add a child
            </a>
            <a class="btn btn-primary" href="find-hospital.html">
              <i class="bi bi-geo-alt" aria-hidden="true"></i> Find a hospital
            </a>
          </div>
        </div>

        <!-- Child 1 -->
        <article class="mb-5" aria-labelledby="child1Name" id="child-ayesha-khan" data-print-record>
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
              <span class="eyebrow">Child 1</span>
              <h3 id="child1Name" class="h2 mb-1">Ayesha Khan</h3>
              <p class="text-muted mb-0">Vaccination record overview</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-outline-primary" type="button" data-print data-print-target="#child-ayesha-khan">
                <i class="bi bi-printer" aria-hidden="true"></i> Print record
              </button>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                  <h4 class="h5 mb-1">Child details</h4>
                  <p class="small text-muted mb-0">Profile details on file.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button class="btn btn-sm btn-outline-primary" type="button">
                    <i class="bi bi-pencil" aria-hidden="true"></i> Edit details
                  </button>
                  <button class="btn btn-sm btn-outline-danger" type="button">
                    <i class="bi bi-trash" aria-hidden="true"></i> Remove child
                  </button>
                </div>
              </div>
              <dl class="row mb-0 small">
                <dt class="col-sm-4 col-lg-3">Full name</dt>
                <dd class="col-sm-8 col-lg-9">Ayesha Khan</dd>

                <dt class="col-sm-4 col-lg-3">Date of birth</dt>
                <dd class="col-sm-8 col-lg-9"><time datetime="2024-11-02">2 Nov 2024</time></dd>

                <dt class="col-sm-4 col-lg-3">Age</dt>
                <dd class="col-sm-8 col-lg-9">2 years 1 month</dd>

                <dt class="col-sm-4 col-lg-3">Gender</dt>
                <dd class="col-sm-8 col-lg-9">Female</dd>

                <dt class="col-sm-4 col-lg-3">Blood group</dt>
                <dd class="col-sm-8 col-lg-9">O+</dd>

                <dt class="col-sm-4 col-lg-3">Birth weight</dt>
                <dd class="col-sm-8 col-lg-9">3.1 kg</dd>

                <dt class="col-sm-4 col-lg-3">Place of birth</dt>
                <dd class="col-sm-8 col-lg-9">Karachi</dd>

                <dt class="col-sm-4 col-lg-3">Medical notes / allergies</dt>
                <dd class="col-sm-8 col-lg-9 mb-0">No known allergies</dd>

                <dt class="col-sm-4 col-lg-3">Parent / guardian</dt>
                <dd class="col-sm-8 col-lg-9">Ayesha Khan (mother)</dd>
              </dl>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-body">
              <h4 class="h5 mb-1">Appointment information</h4>
              <p class="small text-muted mb-3">Confirm these details with the hospital before you travel.</p>
              <dl class="row mb-0 small">
                <dt class="col-sm-4 col-lg-3">Vaccine</dt>
                <dd class="col-sm-8 col-lg-9">BCG</dd>

                <dt class="col-sm-4 col-lg-3">Hospital</dt>
                <dd class="col-sm-8 col-lg-9">Al-Shifa Meridian Hospital (Placeholder)</dd>

                <dt class="col-sm-4 col-lg-3">Appointment date</dt>
                <dd class="col-sm-8 col-lg-9"><time datetime="2026-12-28">28 Dec 2026</time></dd>

                <dt class="col-sm-4 col-lg-3">Appointment time</dt>
                <dd class="col-sm-8 col-lg-9">Morning</dd>

                <dt class="col-sm-4 col-lg-3">Hospital address</dt>
                <dd class="col-sm-8 col-lg-9">Gulshan-e-Iqbal, East, Karachi</dd>

                <dt class="col-sm-4 col-lg-3">Hospital phone</dt>
                <dd class="col-sm-8 col-lg-9"><a href="tel:+923000000000">+92 300 0000000</a></dd>
              </dl>
            </div>
          </div>

          <div class="tracker-summary mb-4" role="group" aria-label="Ayesha Khan tracker summary">
            <div class="summary-tile">
              <span class="summary-value">2</span>
              <span class="summary-label">Entries recorded</span>
            </div>
            <div class="summary-tile">
              <span class="summary-value">1</span>
              <span class="summary-label">Entry to confirm with a provider</span>
            </div>
            <div class="summary-tile">
              <span class="summary-value">28 Dec 2026</span>
              <span class="summary-label">Next visit</span>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
                <h4 class="h5 mb-0">Vaccination record</h4>
                <span class="small text-muted">Recorded visit dates</span>
              </div>
              <section class="table-responsive" tabindex="0" aria-label="Vaccination record for Ayesha Khan">
                <table class="table align-middle">
                  <caption class="visually-hidden">Vaccination entries for Ayesha Khan</caption>
                  <thead>
                    <tr>
                      <th scope="col">Vaccine</th>
                      <th scope="col">Record status</th>
                      <th scope="col">Recorded date</th>
                      <th scope="col">Note</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">BCG</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2024-11-03">3 Nov 2024</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">OPV</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2024-11-03">3 Nov 2024</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">Pentavalent</th>
                      <td><span class="status-badge status-neutral"><i class="bi bi-question-circle"
                            aria-hidden="true"></i> Confirm record</span></td>
                      <td>Not provided</td>
                      <td>Check the vaccination card with a health professional</td>
                    </tr>
                  </tbody>
                </table>
              </section>
            </div>
          </div>
        </article>

        <!-- Child 2 -->
        <article aria-labelledby="child2Name" id="child-muhammad-ali" data-print-record>
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
              <span class="eyebrow">Child 2</span>
              <h3 id="child2Name" class="h2 mb-1">Muhammad Ali</h3>
              <p class="text-muted mb-0">Vaccination record overview</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button class="btn btn-outline-primary" type="button" data-print
                data-print-target="#child-muhammad-ali">
                <i class="bi bi-printer" aria-hidden="true"></i> Print record
              </button>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                  <h4 class="h5 mb-1">Child details</h4>
                  <p class="small text-muted mb-0">Profile details on file.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button class="btn btn-sm btn-outline-primary" type="button">
                    <i class="bi bi-pencil" aria-hidden="true"></i> Edit details
                  </button>
                  <button class="btn btn-sm btn-outline-danger" type="button">
                    <i class="bi bi-trash" aria-hidden="true"></i> Remove child
                  </button>
                </div>
              </div>
              <dl class="row mb-0 small">
                <dt class="col-sm-4 col-lg-3">Full name</dt>
                <dd class="col-sm-8 col-lg-9">Muhammad Ali</dd>

                <dt class="col-sm-4 col-lg-3">Date of birth</dt>
                <dd class="col-sm-8 col-lg-9"><time datetime="2022-03-15">15 Mar 2022</time></dd>

                <dt class="col-sm-4 col-lg-3">Age</dt>
                <dd class="col-sm-8 col-lg-9">4 years 9 months</dd>

                <dt class="col-sm-4 col-lg-3">Gender</dt>
                <dd class="col-sm-8 col-lg-9">Male</dd>

                <dt class="col-sm-4 col-lg-3">Blood group</dt>
                <dd class="col-sm-8 col-lg-9">A+</dd>

                <dt class="col-sm-4 col-lg-3">Birth weight</dt>
                <dd class="col-sm-8 col-lg-9">2.9 kg</dd>

                <dt class="col-sm-4 col-lg-3">Place of birth</dt>
                <dd class="col-sm-8 col-lg-9">Karachi</dd>

                <dt class="col-sm-4 col-lg-3">Medical notes / allergies</dt>
                <dd class="col-sm-8 col-lg-9 mb-0">Mild eczema. Mention to provider before vaccination.</dd>

                <dt class="col-sm-4 col-lg-3">Parent / guardian</dt>
                <dd class="col-sm-8 col-lg-9">Ayesha Khan (mother)</dd>
              </dl>
            </div>
          </div>

          <div class="card mb-4">
            <div class="card-body">
              <h4 class="h5 mb-1">Appointment information</h4>
              <p class="small text-muted mb-3">Confirm these details with the hospital before you travel.</p>
              <dl class="row mb-0 small">
                <dt class="col-sm-4 col-lg-3">Vaccine</dt>
                <dd class="col-sm-8 col-lg-9">PCV</dd>

                <dt class="col-sm-4 col-lg-3">Hospital</dt>
                <dd class="col-sm-8 col-lg-9">Gulshan Community Care Centre (Placeholder)</dd>

                <dt class="col-sm-4 col-lg-3">Appointment date</dt>
                <dd class="col-sm-8 col-lg-9"><time datetime="2027-01-05">5 Jan 2027</time></dd>

                <dt class="col-sm-4 col-lg-3">Appointment time</dt>
                <dd class="col-sm-8 col-lg-9">Afternoon</dd>

                <dt class="col-sm-4 col-lg-3">Hospital address</dt>
                <dd class="col-sm-8 col-lg-9">Gulistan-e-Johar, East, Karachi</dd>

                <dt class="col-sm-4 col-lg-3">Hospital phone</dt>
                <dd class="col-sm-8 col-lg-9"><a href="tel:+923000000000">+92 300 0000000</a></dd>
              </dl>
            </div>
          </div>

          <div class="tracker-summary mb-4" role="group" aria-label="Muhammad Ali tracker summary">
            <div class="summary-tile">
              <span class="summary-value">4</span>
              <span class="summary-label">Entries recorded</span>
            </div>
            <div class="summary-tile">
              <span class="summary-value">1</span>
              <span class="summary-label">Entry to confirm with a provider</span>
            </div>
            <div class="summary-tile">
              <span class="summary-value">5 Jan 2027</span>
              <span class="summary-label">Next visit</span>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
                <h4 class="h5 mb-0">Vaccination record</h4>
                <span class="small text-muted">Recorded visit dates</span>
              </div>
              <section class="table-responsive" tabindex="0" aria-label="Vaccination record for Muhammad Ali">
                <table class="table align-middle">
                  <caption class="visually-hidden">Vaccination entries for Muhammad Ali</caption>
                  <thead>
                    <tr>
                      <th scope="col">Vaccine</th>
                      <th scope="col">Record status</th>
                      <th scope="col">Recorded date</th>
                      <th scope="col">Note</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">BCG</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2022-03-16">16 Mar 2022</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">OPV</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2022-05-20">20 May 2022</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">Pentavalent</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2022-05-20">20 May 2022</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">PCV</th>
                      <td><span class="status-badge status-completed"><i class="bi bi-check-circle"
                            aria-hidden="true"></i> Recorded</span></td>
                      <td><time datetime="2022-05-20">20 May 2022</time></td>
                      <td>Recorded at partner clinic</td>
                    </tr>
                    <tr>
                      <th scope="row">Measles-rubella</th>
                      <td><span class="status-badge status-neutral"><i class="bi bi-question-circle"
                            aria-hidden="true"></i> Confirm record</span></td>
                      <td>Not provided</td>
                      <td>Check the vaccination card with a health professional</td>
                    </tr>
                  </tbody>
                </table>
              </section>
              <p class="small text-muted mt-3 mb-0">Keep your child's vaccination card updated and bring it to every
                visit.</p>
            </div>
          </div>
        </article>
      </div>
    </section>

    <section class="section pt-0" aria-labelledby="trackerLoginTitle" data-auth-visible="logged-out">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="auth-panel h-100 d-flex flex-column">
              <span class="eyebrow">Vaccination tracker</span>
              <h2 id="trackerLoginTitle" class="h3">Sign in to view your child's tracker</h2>
              <p class="text-muted">Keep vaccination entries, notes and next steps in one place so you can review them
                before a visit.</p>
              <p class="small text-muted">Keep your family's vaccination records organized in one place.</p>
              <div class="d-flex flex-wrap gap-2 mt-auto pt-3">
                <a class="btn btn-primary" href="login.html" data-auth-link="login">
                  <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login
                </a>
                <a class="btn btn-outline-primary" href="register.html" data-auth-link="register">Create an account</a>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="auth-aside h-100">
              <h3 class="h5">What the tracker shows</h3>
              <ul class="auth-feature-list">
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-clipboard2-check" aria-hidden="true"></i></span>
                  <div>
                    <strong>Recorded visits</strong>
                    <p class="small mb-0">See which vaccination entries are already on your child's card.</p>
                  </div>
                </li>
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-question-circle" aria-hidden="true"></i></span>
                  <div>
                    <strong>Entries to confirm</strong>
                    <p class="small mb-0">Flag details that need checking with a qualified health professional.</p>
                  </div>
                </li>
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                  <div>
                    <strong>Next visit planning</strong>
                    <p class="small mb-0">Keep the next appointment and any questions in view.</p>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="scheduleGuideTitle">
      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-8">
            <h2 id="scheduleGuideTitle">Keep each visit on track</h2>
            <p class="lead">A vaccination card helps your family and care team keep a clear record of the doses your
              child has received.</p>
            <div class="row g-3 mt-2">
              <div class="col-md-4">
                <article class="card h-100">
                  <div class="card-body">
                    <span class="step-number">1</span>
                    <h3 class="h5">Bring the record</h3>
                    <p class="small text-muted mb-0">Take your child's vaccination card to every visit, even if some
                      details are missing.</p>
                  </div>
                </article>
              </div>
              <div class="col-md-4">
                <article class="card h-100">
                  <div class="card-body">
                    <span class="step-number">2</span>
                    <h3 class="h5">Ask what's next</h3>
                    <p class="small text-muted mb-0">Ask the health professional which vaccines are due and when to
                      return.</p>
                  </div>
                </article>
              </div>
              <div class="col-md-4">
                <article class="card h-100">
                  <div class="card-body">
                    <span class="step-number">3</span>
                    <h3 class="h5">Update the card</h3>
                    <p class="small text-muted mb-0">After each visit, check that the dose and next appointment are
                      recorded.</p>
                  </div>
                </article>
              </div>
            </div>
          </div>
          <aside class="col-lg-4">
            <div class="card mb-3">
              <div class="card-body">
                <span class="icon-badge"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                <h2 class="h5">Missed a visit?</h2>
                <p class="text-muted small">Contact a qualified health professional. They can review the vaccination
                  record and advise on the next step.</p>
                <a class="btn btn-sm btn-outline-primary" href="find-hospital.html">Find a hospital</a>
              </div>
            </div>
            <div class="callout">
              <p class="small mb-0"><strong>Remember:</strong> vaccination guidance can change. Confirm the latest
                recommendations with your healthcare provider.</p>
            </div>
          </aside>
        </div>
      </div>
    </section>

  </main>
@endsection
