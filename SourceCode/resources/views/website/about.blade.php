@extends('my_Layouts.weblayout')

@section('webContent')

  <main id="main">
    <div class="page-header">
      <div class="container">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About</li>
          </ol>
        </nav>
        <h1>About Hamdam</h1>
        <p class="lead">A coordination platform built around one idea: every child should be able to reach timely
          vaccination, with someone kind to help along the way.</p>
      </div>
    </div>

    <section class="section" aria-labelledby="storyTitle">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <span class="eyebrow">Our story</span>
            <h2 id="storyTitle">Built for the gap between families and services</h2>
            <p>Hamdam Child Health Alliance is a non-profit platform. It does not own or run clinics. Instead, it helps
              parents find partner hospitals, understand the schedule and stay connected to local support.</p>
            <p class="text-muted">The model is simple. Hospitals deliver vaccination. Parent Circles help with awareness,
              directions and follow-up. HCHA coordinates information and access, and keeps fundraising secondary.</p>
            <p class="small text-muted mb-0">We work with families, partner hospitals, and community volunteers across
              Karachi.</p>
          </div>
          <div class="col-lg-6">
            <figure class="mb-0">
              <img class="img-fluid rounded-hcha shadow-sm"
                src="https://images.pexels.com/photos/3993241/pexels-photo-3993241.jpeg?auto=compress&cs=tinysrgb&w=1200"
                alt="Healthcare professional preparing a vaccine" width="1200" height="800" loading="lazy">
              <figcaption class="small text-muted mt-2">Community support is part of the HCHA model.</figcaption>
            </figure>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="missionTitle">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <span class="icon-badge"><i class="bi bi-compass" aria-hidden="true"></i></span>
                <h2 id="missionTitle" class="h4">Vision</h2>
                <p class="text-muted mb-0">A Karachi where every child can reach timely vaccination, and every parent
                  knows where to go and who to ask.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <span class="icon-badge icon-badge--sage"><i class="bi bi-flag" aria-hidden="true"></i></span>
                <h2 class="h4">Mission</h2>
                <p class="text-muted mb-0">Connect parents with partner hospitals and neighbourhood volunteers, share
                  clear information, and reduce practical barriers to access.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4 mt-1">
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h5">Calm and factual</h3>
                <p class="text-muted small mb-0">We avoid fear, blame and pressure. We use plain language and point people
                  to qualified professionals.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h5">Local first</h3>
                <p class="text-muted small mb-0">Neighbourhood knowledge matters. Parent Circles are led by people who
                  live and work in the area.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card h-100">
              <div class="card-body">
                <h3 class="h5">Private by design</h3>
                <p class="text-muted small mb-0">We collect as little data as possible and protect your family's
                  information.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="journeyTitle">
      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-4">
            <span class="eyebrow">Journey</span>
            <h2 id="journeyTitle">Our journey</h2>
            <p class="text-muted">Our journey grows with the families and partners we serve.</p>
          </div>
          <div class="col-lg-8">
            <ol class="list-group list-group-flush">
              <li class="list-group-item bg-transparent px-0 py-3">
                <span class="small-caps d-block">2021</span>
                <strong>Idea and listening phase.</strong> Conversations with parents, volunteers and hospital staff.
              </li>
              <li class="list-group-item bg-transparent px-0 py-3">
                <span class="small-caps d-block">2022</span>
                <strong>First partner listings.</strong> A small group of partner hospitals joins the coordination
                network.
              </li>
              <li class="list-group-item bg-transparent px-0 py-3">
                <span class="small-caps d-block">2024</span>
                <strong>Parent Circles begin.</strong> Neighbourhood volunteers start awareness and accompaniment support.
              </li>
              <li class="list-group-item bg-transparent px-0 py-3">
                <span class="small-caps d-block">2026</span>
                <strong>Website launch.</strong> A calm, accessible front door for parents, hospitals and supporters.
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="governanceTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">Governance</span>
          <h2 id="governanceTitle">Accountability</h2>
          <p class="lead mb-0">Our team is committed to transparency and accountable governance.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="avatar mb-3" aria-hidden="true">FS</span>
                <h3 class="h6 mb-1">Farhana Siddiqui</h3>
                <p class="small text-muted mb-0">Chairperson · community health volunteer.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="avatar mb-3" aria-hidden="true">IA</span>
                <h3 class="h6 mb-1">Imran Ahmed</h3>
                <p class="small text-muted mb-0">Finance lead · finance volunteer.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="avatar mb-3" aria-hidden="true">RH</span>
                <h3 class="h6 mb-1">Rabia Hussain</h3>
                <p class="small text-muted mb-0">Safeguarding lead · safeguarding volunteer.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="card h-100">
              <div class="card-body">
                <span class="avatar mb-3" aria-hidden="true">YM</span>
                <h3 class="h6 mb-1">Yousuf Memon</h3>
                <p class="small text-muted mb-0">Community lead · community organiser.</p>
              </div>
            </div>
          </div>
        </div>
        <p class="small text-muted mt-3 mb-0">Registered with the relevant authorities. Certified for community health
          work. Audit and annual reports are available on request.</p>
      </div>
    </section>

    <section class="section" id="contact" aria-labelledby="contactTitle">
      <div class="container">
        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <span class="eyebrow">Contact</span>
            <h2 id="contactTitle">Talk to the team</h2>
            <p class="text-muted">Get in touch with our team.</p>
            <ul class="list-unstyled small">
              <li class="mb-2"><i class="bi bi-telephone me-2 text-primary" aria-hidden="true"></i> <a
                  href="tel:+923000000000">+92 300 0000000</a> (helpline)</li>
              <li class="mb-2"><i class="bi bi-envelope me-2 text-primary" aria-hidden="true"></i> <a
                  href="mailto:hello@example.org">hello@example.org</a></li>
              <li class="mb-2"><i class="bi bi-geo-alt me-2 text-primary" aria-hidden="true"></i> Gulshan-e-Iqbal,
                Karachi</li>
              <li class="mb-0"><i class="bi bi-clock me-2 text-primary" aria-hidden="true"></i> Monday to Friday,
                9:00 am – 4:00 pm (office hours)</li>
            </ul>
            <figure class="mt-4 mb-0">
              <div class="ratio ratio-4x3 rounded-hcha border overflow-hidden">
                <iframe title="Map centered on Karachi"
                  src="https://www.google.com/maps?q=Karachi,Pakistan&z=11&output=embed" loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade" style="border:0;"></iframe>
              </div>
              <figcaption class="small text-muted mt-2">Find us in Gulshan-e-Iqbal, Karachi.</figcaption>
            </figure>
          </div>
          <div class="col-lg-7">
            <div class="form-panel">
              <h3 class="h4">Send a message</h3>
              <form data-form data-message="Your message has been sent." novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="contactName">Name <span aria-hidden="true">*</span></label>
                    <input class="form-control" type="text" id="contactName" name="name" autocomplete="name"
                      required>
                    <div class="invalid-feedback">Enter your name.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="contactEmail">Email <span aria-hidden="true">*</span></label>
                    <input class="form-control" type="email" id="contactEmail" name="email" autocomplete="email"
                      required>
                    <div class="invalid-feedback">Enter a valid email address.</div>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="contactSubject">Subject</label>
                    <select class="form-select" id="contactSubject" name="subject">
                      <option value="General question">General question</option>
                      <option value="Hospital partnership">Hospital partnership</option>
                      <option value="Volunteering">Volunteering</option>
                      <option value="Donation">Donation</option>
                      <option value="Privacy request">Privacy request</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="contactMessage">Message <span aria-hidden="true">*</span></label>
                    <textarea class="form-control" id="contactMessage" name="message" rows="5" required></textarea>
                    <div class="invalid-feedback">Enter a message.</div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="contactConsent" required>
                      <label class="form-check-label" for="contactConsent">I agree to be contacted about this enquiry.
                        <span aria-hidden="true">*</span></label>
                      <div class="invalid-feedback">Please confirm to continue.</div>
                    </div>
                  </div>
                </div>
                <div class="visually-hidden" aria-hidden="true">
                  <label for="contactWebsite">Leave this field empty</label>
                  <input type="text" id="contactWebsite" name="website" data-honeypot tabindex="-1"
                    autocomplete="off">
                </div>
                <button class="btn btn-primary mt-3" type="submit">Send message</button>
                <p class="form-privacy-note mb-0 mt-3">Please do not include sensitive medical details in this form.</p>
                <div class="confirmation-panel mt-3" data-notice role="status" tabindex="-1" hidden></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" id="privacy" aria-labelledby="privacyTitle">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-4">
            <span class="eyebrow">Privacy promise</span>
            <h2 id="privacyTitle">Children's and parents' data</h2>
            <p class="small text-muted">We are committed to protecting your family's privacy.</p>
          </div>
          <div class="col-lg-8">
            <ul class="list-unstyled">
              <li class="d-flex gap-2 mb-3"><i class="bi bi-shield-check text-primary fs-5"
                  aria-hidden="true"></i><span>Your information is handled with care and kept private.</span></li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-shield-check text-primary fs-5"
                  aria-hidden="true"></i><span>No child or parent data is written to localStorage, sessionStorage,
                  cookies or the URL. Query strings may contain only non-personal values such as a hospital ID.</span>
              </li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-shield-check text-primary fs-5"
                  aria-hidden="true"></i><span>Your account information is kept secure.</span></li>
              <li class="d-flex gap-2 mb-3"><i class="bi bi-shield-check text-primary fs-5"
                  aria-hidden="true"></i><span>We use respectful imagery and protect the privacy of the families we
                  serve.</span></li>
              <li class="d-flex gap-2 mb-0"><i class="bi bi-shield-check text-primary fs-5"
                  aria-hidden="true"></i><span>Collect the minimum data needed for a clear purpose, set a retention
                  period, and give families a way to ask for correction or deletion.</span></li>
            </ul>
            <p class="small text-muted mb-0">For a real service, add: the lawful basis for processing, who can access
              data, how long it is kept, how it is secured, and how to make a complaint.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-label="Call to action">
      <div class="container">
        <div class="cta-banner">
          <div class="row align-items-center g-4">
            <div class="col-lg-8">
              <h2 class="h2">Find a partner hospital near you.</h2>
              <p class="lead mb-0">Search by district, vaccine, day, cost and accessibility.</p>
            </div>
            <div class="col-lg-4">
              <a class="btn btn-accent btn-lg w-100" href="{{ route('find-hospital') }}">Find a Vaccination Point</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
