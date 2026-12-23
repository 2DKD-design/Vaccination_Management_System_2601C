@extends('my_Layouts.weblayout')

@section('webContent')

  <main id="main">
    <section class="hero" aria-labelledby="heroTitle">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <span class="eyebrow">A Karachi coordination platform</span>
            <h1 id="heroTitle">Helping every child in Karachi get vaccinated on time.</h1>
            <p class="lead">We connect parents and guardians with partner hospitals, help you understand the
              vaccination schedule, and link you to neighbourhood Parent Circles for practical support.</p>
            <div class="hero-actions">
              <a class="btn btn-accent btn-lg" href="{{ route('find-hospital') }}">
                <i class="bi bi-geo-alt" aria-hidden="true"></i> Find a Vaccination Point
              </a>
              <a class="btn btn-outline-primary btn-lg" href="{{ route('hospitals') }}">Hospitals: Join the Network</a>
            </div>
            <p class="hero-note">
              <i class="bi bi-info-circle" aria-hidden="true"></i>
              <span>HCHA does not run clinics. Vaccination is delivered by independent partner hospitals. All
                information is provided for guidance and planning.</span>
            </p>
          </div>
          <div class="col-lg-6">
            <div class="quick-search">
              <h2 class="h3 mb-1">Find a nearby partner hospital</h2>
              <p class="text-muted small mb-3">Search by area and vaccine. You can refine days, cost and accessibility
                on the next page.</p>
              <form action="{{ route('find-hospital') }}" method="get">
                <div class="mb-3">
                  <label class="form-label" for="homeArea">Area or district</label>
                  <select class="form-select" id="homeArea" name="district">
                    <option value="">All districts</option>
                    <option value="East">East</option>
                    <option value="West">West</option>
                    <option value="South">South</option>
                    <option value="Central">Central</option>
                    <option value="Korangi">Korangi</option>
                    <option value="Malir">Malir</option>
                    <option value="Keamari">Keamari</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label" id="multiple-select-field" for="homeVaccine" multiple>Vaccine</label>
                  <select class="form-select" id="homeVaccine" name="vaccine">
                    <option value="">Any vaccine</option>
                    <option value="BCG">BCG</option>
                    <option value="OPV">OPV</option>
                    <option value="Pentavalent">Pentavalent</option>
                    <option value="PCV">PCV</option>
                    <option value="Rotavirus">Rotavirus</option>
                    <option value="Measles-Rubella">Measles-Rubella</option>
                  </select>
                </div>
                <button class="btn btn-accent w-100" type="submit">
                  <i class="bi bi-search" aria-hidden="true"></i> Search hospitals
                </button>
              </form>
              <p class="small text-muted mt-3 mb-0">Prefer to talk? Call the helpline on <a
                  href="tel:+923000000000">+92 300 0000000</a>.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="impact-strip py-4" aria-labelledby="impactTitle">
      <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <h2 id="impactTitle" class="h6 mb-0">Our reach</h2>
          <span class="small text-muted">Together with families and partners across Karachi.</span>
        </div>
        <div class="row g-3">
          <div class="col-6 col-lg-3">
            <div class="stat-card">
              <span class="stat-value counter" data-count-to="18400">18,400</span>
              <span class="stat-label">Children reached</span>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-card">
              <span class="stat-value counter" data-count-to="14">14</span>
              <span class="stat-label">Partner hospitals</span>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-card">
              <span class="stat-value counter" data-count-to="22">22</span>
              <span class="stat-label">Parent Circles</span>
            </div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="stat-card">
              <span class="stat-value counter" data-count-to="31">31</span>
              <span class="stat-label">Neighbourhoods covered</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="howTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">For parents and guardians</span>
          <h2 id="howTitle">How it works</h2>
          <p class="lead mb-0">Three simple steps, with a real person to help when you need one.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card card-hover h-100">
              <div class="card-body">
                <span class="step-number">1</span>
                <h3 class="h4">Find a hospital</h3>
                <p class="text-muted mb-0">Search partner hospitals by area, vaccine, day and cost. Each listing shows
                  walk-in, language and accessibility details.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card card-hover h-100">
              <div class="card-body">
                <span class="step-number">2</span>
                <h3 class="h4">Book or request a slot</h3>
                <p class="text-muted mb-0">Send a request from the hospital listing, or call the hospital directly.
                  Call the hospital directly to confirm availability and arrange your visit.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card card-hover h-100">
              <div class="card-body">
                <span class="step-number">3</span>
                <h3 class="h4">Get reminders and follow-up</h3>
                <p class="text-muted mb-0">A Parent Circle volunteer can help with reminders, directions and a friendly
                  follow-up after a missed visit.</p>
              </div>
            </div>
          </div>
        </div>
        <p class="small text-muted mt-3 mb-0">Contact the hospital directly to confirm appointments and availability.
        </p>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="audienceTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">Two ways to work with us</span>
          <h2 id="audienceTitle">Parents and hospitals, connected</h2>
          <p class="lead mb-0">This is a coordination platform. Hospitals deliver care. Parent Circles provide local
            support.</p>
        </div>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card audience-card card-hover h-100">
              <div class="card-body">
                <span class="icon-badge"><i class="bi bi-people" aria-hidden="true"></i></span>
                <h3 class="h4">For parents and guardians</h3>
                <ul class="text-muted">
                  <li>See which partner hospitals offer the vaccine your child needs.</li>
                  <li>Filter by cost, day, walk-ins, language and accessibility.</li>
                  <li>Get a calm reminder path and a follow-up call from a volunteer.</li>
                </ul>
                <a class="btn btn-primary" href="{{ route('find-hospital') }}">Find a hospital</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card audience-card audience-card--hospital card-hover h-100">
              <div class="card-body">
                <span class="icon-badge icon-badge--sage"><i class="bi bi-hospital" aria-hidden="true"></i></span>
                <h3 class="h4">For hospitals</h3>
                <ul class="text-muted">
                  <li>Share vaccine availability, outreach days and service details.</li>
                  <li>Reach parents in the neighbourhoods you already serve.</li>
                  <li>Join a network that supports access without replacing your services.</li>
                </ul>
                <a class="btn btn-outline-primary" href="{{ route('hospitals') }}">Join the network</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="whyTitle">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <figure class="mb-0">
              <img class="img-fluid rounded-hcha shadow-sm"
                src="https://images.pexels.com/photos/3993241/pexels-photo-3993241.jpeg?auto=compress&cs=tinysrgb&w=1200"
                alt="Healthcare worker preparing a vaccine in a clinical setting" width="1200" height="800"
                loading="lazy">
              <figcaption class="small text-muted mt-2">Vaccination support in action across Karachi.</figcaption>
            </figure>
          </div>
          <div class="col-lg-6">
            <span class="eyebrow">Plain-language explainer</span>
            <h2 id="whyTitle">Why timely vaccination matters</h2>
            <p>Vaccines work best when they are given at the recommended times. If a dose is missed, there is often a
              way to catch up with your child's doctor.</p>
            <p class="text-muted">Always speak with a qualified health professional about your child's needs.</p>
            <div class="callout">
              <p class="small mb-0"><strong>Source:</strong> National and provincial immunisation programme guidance.
              </p>
            </div>
            <a class="btn btn-outline-primary mt-3" href="{{ route('schedule') }}">View the vaccination schedule</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="faqTitle">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-4">
            <span class="eyebrow">Common questions</span>
            <h2 id="faqTitle">Questions parents ask</h2>
            <p class="text-muted">Short, plain-language answers for parents and caregivers.</p>
            <a class="link-quiet" href="{{ route('about') }}#contact">Still have a question? Contact us <i
                class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </div>
          <div class="col-lg-8">
            <div class="accordion" id="homeFaq">
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne"
                    aria-expanded="true" aria-controls="faqOne">
                    Does HCHA give vaccinations?
                  </button>
                </h3>
                <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#homeFaq">
                  <div class="accordion-body">No. HCHA is a coordination platform. It does not own or run clinics.
                    Vaccination is delivered by independent partner hospitals.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
                    How much will a visit cost?
                  </button>
                </h3>
                <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                  <div class="accordion-body">Partner listings are marked free, subsidized or paid. Call the hospital
                    to confirm the current cost before you travel.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
                    What if my child missed a dose?
                  </button>
                </h3>
                <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                  <div class="accordion-body">Try not to worry. Speak with your child's doctor or a partner hospital
                    about the best next step. Do not use this website to work out doses. If you need help finding a
                    hospital, use the hospital finder.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
                    What should I bring to the appointment?
                  </button>
                </h3>
                <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                  <div class="accordion-body">Bring the child's vaccination record, any hospital card, parent or
                    guardian identification, and a phone number. Ask the hospital what it needs before you go.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faqFive" aria-expanded="false" aria-controls="faqFive">
                    Who should I ask about side effects?
                  </button>
                </h3>
                <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                  <div class="accordion-body">Speak with your child's doctor or the hospital that gave the vaccine. If
                    your child seems very unwell, seek medical care promptly. This website does not provide medical
                    advice.</div>
                </div>
              </div>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#faqSix" aria-expanded="false" aria-controls="faqSix">
                    Where can I find a hospital near me?
                  </button>
                </h3>
                <div id="faqSix" class="accordion-collapse collapse" data-bs-parent="#homeFaq">
                  <div class="accordion-body">Use the hospital finder to filter by district, vaccine, day, cost and
                    accessibility. You can also call the helpline on +92 300 0000000.</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="circlesTitle">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-7">
            <span class="eyebrow">Parent Circles</span>
            <h2 id="circlesTitle">Neighbours helping neighbours</h2>
            <p class="lead">Parent Circles are small groups of local volunteers who share clear information,
              accompany families to partner hospitals and follow up on missed vaccinations.</p>
            <p class="text-muted">Volunteers do not give medical advice. They help with access, directions and
              confidence. Every volunteer agrees to a code of conduct and safeguarding rules.</p>
            <a class="btn btn-outline-primary" href="{{ route('hospitals') }}#apply">Ask about volunteering</a>
          </div>
          <div class="col-lg-5">
            <figure class="testimonial mb-0">
              <blockquote class="mb-2">“I was not sure which hospital to visit. A volunteer from my area helped me
                find a place close by and explained what to bring.”</blockquote>
              <figcaption>Sana R., parent, Gulshan-e-Iqbal ( testimonial)</figcaption>
            </figure>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="supportTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">Support the mission</span>
          <h2 id="supportTitle">Sponsor a child's vaccination</h2>
          <p class="lead mb-0">Gifts fund access support such as local transport, outreach days, volunteer training and
            reminders.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="support-tier card-hover">
              <span class="tier-amount">Rs 500</span>
              <p class="text-muted mb-0">Could help with a family's local transport to a partner hospital. outcome.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="support-tier card-hover">
              <span class="tier-amount">Rs 1,000</span>
              <p class="text-muted mb-0">Could help print reminder cards and support follow-up calls. outcome.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="support-tier card-hover">
              <span class="tier-amount">Rs 25,000</span>
              <p class="text-muted mb-0">Could support a neighbourhood outreach day with a partner hospital. outcome.
              </p>
            </div>
          </div>
        </div>
        <div class="row g-3 align-items-center mt-1">
          <div class="col-lg-8">
            <p class="small text-muted mb-0"><strong>Zakat note:</strong> Zakat-eligible gifts are kept separate from
              general giving. They are reported separately.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a class="btn btn-accent" href="{{ route('donate') }}"><i class="bi bi-heart" aria-hidden="true"></i> Support
              Us</a>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-label="Call to action">
      <div class="container">
        <div class="cta-banner">
          <div class="row align-items-center g-4">
            <div class="col-lg-8">
              <span class="eyebrow eyebrow--light">Start here</span>
              <h2 class="h2">Find a partner hospital near you.</h2>
              <p class="lead mb-0">Or help your hospital join the network and reach more families in Karachi.</p>
            </div>
            <div class="col-lg-4">
              <div class="d-flex flex-column gap-2">
                <a class="btn btn-accent btn-lg" href="{{ route('find-hospital') }}">Find a Vaccination Point</a>
                <a class="btn btn-outline-light" href="{{ route('hospitals') }}">Hospitals: Join the Network</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

@endsection
