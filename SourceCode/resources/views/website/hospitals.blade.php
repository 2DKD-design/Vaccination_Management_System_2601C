@extends('my_Layouts.hospital-public-layout')

@section('webContent')
  <main id="main">
    <section class="page-header page-header--hospital">
      <div class="container">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">For hospitals</li>
          </ol>
        </nav>
        <span class="eyebrow">Hospital partnership</span>
        <h1>Partner with Hamdam</h1>
        <p class="lead">Register your hospital, clinic or vaccination centre so families across Karachi can find your
          services. Partner hospitals keep full clinical control.</p>
      </div>
    </section>

    <section class="section" id="apply" aria-labelledby="applyTitle">
      <div class="container">
        <span id="join" class="visually-hidden">Hospital partnership registration</span>
        <div class="row g-4 g-lg-5 align-items-stretch">
          <div class="col-lg-7">
            <div class="auth-panel auth-panel--hospital h-100">
              <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                <div>
                  <p class="auth-panel-label auth-panel-label--hospital mb-1"><i class="bi bi-hospital"
                      aria-hidden="true"></i> Hospital / clinic registration</p>
                  <h2 class="h3 mb-1" id="applyTitle">Register your facility</h2>
                  <p class="text-muted mb-0 small">Fields marked with <span class="text-danger">*</span> are required.
                    Registration is reviewed by the Hamdam partnerships team.</p>
                </div>
              </div>

              <form action="{{ route('register.hospital.store') }}" method="POST" data-message="Registration submitted successfully." novalidate>
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Registration could not be submitted:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <h3 class="h6 text-uppercase text-muted mt-1 mb-3">1. Facility details</h3>
                <div class="row g-3">
                  <div class="col-md-7">
                    <label class="form-label" for="hpFacilityName">Hospital / clinic name <span
                        class="text-danger">*</span></label>
                    <input class="form-control" id="hpFacilityName" name="hospital_name" type="text"
                      autocomplete="organization" placeholder="e.g. Hamdam Children's Clinic" required>
                    <div class="invalid-feedback">Please enter your hospital name.</div>
                  </div>
                  <div class="col-md-5">
                    <label class="form-label" for="hpFacilityType">Facility type <span
                        class="text-danger">*</span></label>
                    <select class="form-select" id="hpFacilityType" name="facility_type" required>
                      <option value="">Select a type</option>
                      <option value="hospital">Hospital</option>
                      <option value="clinic">Clinic</option>
                      <option value="vaccination-centre">Vaccination centre</option>
                      <option value="mobile-outreach">Mobile outreach unit</option>
                      <option value="other">Other</option>
                    </select>
                    <div class="invalid-feedback">Please choose a facility type.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpDistrict">District <span class="text-danger">*</span></label>
                    <select class="form-select" id="hpDistrict" name="district" required>
                      <option value="">Choose a district</option>
                      <option value="East">East</option>
                      <option value="West">West</option>
                      <option value="South">South</option>
                      <option value="Central">Central</option>
                      <option value="Korangi">Korangi</option>
                      <option value="Malir">Malir</option>
                      <option value="Keamari">Keamari</option>
                    </select>
                    <div class="invalid-feedback">Please choose a district.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpAddress">Street address</label>
                    <input class="form-control" id="hpAddress" name="address" type="text" autocomplete="street-address"
                      placeholder="Area, street, landmark" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpWebsite">Website</label>
                    <input class="form-control" id="hpWebsite" name="website" type="url" autocomplete="url"
                      placeholder="https://">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpRegistration">Facility registration / licence no.</label>
                    <input class="form-control" id="hpRegistration" name="registration_number" type="text"
                      placeholder="Optional, for verification">
                  </div>
                </div>

                <h3 class="h6 text-uppercase text-muted mt-4 mb-3">2. Contact person</h3>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="hpContactName">Full name <span class="text-danger">*</span></label>
                    <input class="form-control" id="hpContactName" name="name" type="text"
                      autocomplete="name" placeholder="Main contact for coordination" required>
                    <div class="invalid-feedback">Please enter a contact person.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpContactRole">Role / job title</label>
                    <input class="form-control" id="hpContactRole" name="contact_role" type="text"
                      autocomplete="organization-title" placeholder="e.g. Vaccination coordinator">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpEmail">Work email <span class="text-danger">*</span></label>
                    <input class="form-control" id="hpEmail" name="email" type="email" autocomplete="email"
                      placeholder="name@hospital.org" required>
                    <div class="invalid-feedback">Please enter a valid work email address.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpPhone">Phone number <span class="text-danger">*</span></label>
                    <input class="form-control" id="hpPhone" name="phone" type="tel" autocomplete="tel"
                      inputmode="tel" placeholder="0300 1234567" pattern="(?:\+92|0)3[0-9]{2}(?: |-)?[0-9]{7}"
                      aria-describedby="hpPhoneHelp" required>
                    <div class="invalid-feedback">Please enter a valid Pakistani mobile number.</div>
                    <div class="form-text" id="hpPhoneHelp">For example, 0300 1234567.</div>
                  </div>
                </div>

                <h3 class="h6 text-uppercase text-muted mt-4 mb-3">3. Vaccination services</h3>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="hpCost">Cost model</label>
                    <select class="form-select" id="hpCost" name="cost">
                      <option value="free">Free</option>
                      <option value="subsidized">Subsidized</option>
                      <option value="paid">Paid</option>
                      <option value="mixed">Mixed</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpHours">Service hours</label>
                    <input class="form-control" id="hpHours" name="hours" type="text"
                      placeholder="e.g. Mon&ndash;Sat, 9am&ndash;5pm">
                  </div>
                  <div class="col-12">
                    <fieldset class="border-0 p-0 m-0">
                      <legend class="form-label">Vaccines offered</legend>
                      <div class="row row-cols-1 row-cols-sm-2 g-2">
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="BCG">
                            <span>BCG</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="OPV">
                            <span>OPV</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="Pentavalent">
                            <span>Pentavalent</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="PCV">
                            <span>PCV</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="Rotavirus">
                            <span>Rotavirus</span>
                          </label>
                        </div>
                        <div class="col">
                          <label class="vaccine-option">
                            <input class="form-check-input" type="checkbox" name="vaccines[]" value="Measles-Rubella">
                            <span>Measles-Rubella</span>
                          </label>
                        </div>
                        <div class="col-12">
                          <label class="form-label" for="hpOtherVaccines">Other vaccine(s)</label>
                          <input class="form-control" id="hpOtherVaccines" name="other_vaccines" type="text"
                            placeholder="e.g. influenza, typhoid" aria-describedby="hpVaccinesHelp">
                        </div>
                      </div>
                      <div class="form-text mt-2" id="hpVaccinesHelp">Select all that apply. Enter any additional
                        vaccine names, separated by commas.</div>
                    </fieldset>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="hpNotes">Anything we should know?</label>
                    <textarea class="form-control" id="hpNotes" name="message" rows="3"
                      placeholder="Accessibility, outreach days, languages spoken, or other services"></textarea>
                  </div>
                </div>

                <h3 class="h6 text-uppercase text-muted mt-4 mb-3">4. Portal account</h3>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="hpPassword">Create a password <span
                        class="text-danger">*</span></label>
                    <input class="form-control" id="hpPassword" name="password" type="password"
                      autocomplete="new-password" placeholder="At least 8 characters" minlength="8" required>
                    <div class="invalid-feedback">Please create a password (at least 8 characters).</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="hpPasswordConfirm">Confirm password <span
                        class="text-danger">*</span></label>
                    <input class="form-control" id="hpPasswordConfirm" name="password_confirmation" type="password"
                      autocomplete="new-password" placeholder="Re-enter password" minlength="8" required>
                    <div class="invalid-feedback">Please confirm your password.</div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="hpAccuracy" name="accuracy" required>
                      <label class="form-check-label" for="hpAccuracy">I confirm the information provided is accurate
                        and that our facility follows applicable vaccine storage and handling requirements. <span
                          class="text-danger">*</span></label>
                      <div class="invalid-feedback">Please confirm to continue.</div>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="hpTerms" name="terms" required>
                      <label class="form-check-label" for="hpTerms">I confirm the information provided is accurate.
                        <span class="text-danger">*</span></label>
                      <div class="invalid-feedback">Please confirm to continue.</div>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="hpUpdates" name="updates">
                      <label class="form-check-label" for="hpUpdates">Send me partnership updates and network
                        news.</label>
                    </div>
                  </div>
                </div>

                <div class="alert alert-success py-2 px-3 small mt-4" data-notice tabindex="-1" hidden></div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                  <button class="btn btn-primary" type="submit">
                    <i class="bi bi-building-add" aria-hidden="true"></i> Submit registration
                  </button>
                  <span class="small text-muted">Already a partner? <a href="{{ route('login.hospital') }}">Sign in</a></span>
                </div>
              </form>

              <hr class="my-4">
              <p class="small text-muted mb-0"><i class="bi bi-shield-check text-primary" aria-hidden="true"></i> No
                facility details, contact information, or clinical data is collected, stored, or transmitted.</p>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="auth-aside auth-aside--hospital h-100">
              <span class="eyebrow">Why partner with us</span>
              <h2 class="h3">A simpler way to reach families</h2>
              <p class="text-muted">Partner hospitals keep full clinical control. Hamdam helps families discover your
                services, follow reminders, and find their way to you.</p>
              <ul class="auth-feature-list">
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-search" aria-hidden="true"></i></span>
                  <span><strong>Be easier to find.</strong> <span class="text-muted">Parents can filter by district,
                      vaccine, day, cost, language and accessibility.</span></span>
                </li>
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-bell" aria-hidden="true"></i></span>
                  <span><strong>Reduce missed visits.</strong> <span class="text-muted">Parent Circle volunteers can
                      remind families and help with directions to your hospital.</span></span>
                </li>
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-clipboard-data" aria-hidden="true"></i></span>
                  <span><strong>Share availability.</strong> <span class="text-muted">Keep families informed about the
                      vaccines, service hours, and outreach days your facility offers.</span></span>
                </li>
                <li>
                  <span class="auth-feature-icon"><i class="bi bi-heart-pulse" aria-hidden="true"></i></span>
                  <span><strong>Stay in control of care.</strong> <span class="text-muted">Your team remains responsible
                      for all clinical decisions and patient records.</span></span>
                </li>
              </ul>

              <div class="auth-note mt-4">
                <p class="small mb-0"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> <strong>What happens
                    next?</strong> We review each registration, arrange a short call about your services, and confirm the
                  details before your facility appears in the network.</p>
              </div>

              <div class="auth-alt-card mt-4">
                <div class="d-flex gap-3 align-items-start">
                  <div class="icon-badge flex-shrink-0"><i class="bi bi-door-open" aria-hidden="true"></i></div>
                  <div>
                    <h3 class="h5 mb-1">Already a partner?</h3>
                    <p class="small text-muted mb-2">Manage your listing, service hours, and vaccines in the hospital
                      portal.</p>
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('login.hospital') }}">Hospital sign in <i
                        class="bi bi-arrow-right" aria-hidden="true"></i></a>
                  </div>
                </div>
                <hr class="my-3">
                <p class="small text-muted mb-0">Looking for care for your child? <a href="{{ route('find-hospital') }}">Find a
                    vaccination point</a> or <a href="{{ route('register.parent') }}">create a parent account</a>.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="stepsTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">Getting started</span>
          <h2 id="stepsTitle">How to join the network</h2>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="step-number">1</span>
                <h3 class="h5">Register your facility</h3>
                <p class="text-muted small mb-0">Share your facility details and the vaccination services you offer.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="step-number">2</span>
                <h3 class="h5">Short call</h3>
                <p class="text-muted small mb-0">A coordinator confirms services, areas, languages and the cost model.
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="step-number">3</span>
                <h3 class="h5">Review</h3>
                <p class="text-muted small mb-0">Documents and safeguarding expectations are reviewed by the relevant
                  team.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="step-number">4</span>
                <h3 class="h5">Go live</h3>
                <p class="text-muted small mb-0">Once approved, your facility Profile helps families find your services
                  and know what to expect.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="askTitle">
      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <span class="eyebrow">What we ask</span>
            <h2 id="askTitle">A responsible care partner</h2>
            <p class="text-muted">We work with providers committed to safe, respectful, and reliable vaccination
              services.</p>
          </div>
          <div class="col-lg-7">
            <ul class="list-unstyled">
              <li class="d-flex gap-2 mb-3"><i class="bi bi-check2-circle text-primary fs-5"
                  aria-hidden="true"></i><span>Operate in Karachi and provide vaccination services through qualified
                  staff.</span></li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-check2-circle text-primary fs-5"
                  aria-hidden="true"></i><span>Follow current national or provincial cold-chain and immunisation
                  guidance.</span></li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-check2-circle text-primary fs-5"
                  aria-hidden="true"></i><span>Share accurate service information and keep availability reasonably
                  current.</span></li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-check2-circle text-primary fs-5"
                  aria-hidden="true"></i><span>Respect patient privacy and never ask HCHA volunteers to handle clinical
                  decisions.</span></li>
              <li class="d-flex gap-2 mb-0"><i class="bi bi-check2-circle text-primary fs-5"
                  aria-hidden="true"></i><span>Provide a named contact for coordination and feedback.</span></li>
            </ul>
            <div class="callout mt-4">
              <p class="small mb-0"><strong>Clinical responsibility:</strong> providers are responsible for clinical
                decisions, vaccine storage and handling, and the accuracy of their service information.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
