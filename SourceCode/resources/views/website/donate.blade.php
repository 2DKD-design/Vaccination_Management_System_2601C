@extends('my_Layouts.weblayout')

@section('webContent')
  <main id="main">
    <div class="page-header">
      <div class="container">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Support us</li>
          </ol>
        </nav>
        <h1>Support the mission</h1>
        <p class="lead">Gifts fund access support around vaccination: local transport, outreach days, volunteer training
          and reminders.</p>
      </div>
    </div>

    <section class="section" aria-labelledby="fundsTitle">
      <div class="container">
        <div class="section-header">
          <span class="eyebrow">Ways to give</span>
          <h2 id="fundsTitle">Choose where your gift goes</h2>
          <p class="lead mb-0">Zakat is kept separate from general giving.</p>
        </div>
        <div class="row g-3">
          <div class="col-md-6 col-lg-3">
            <div class="support-tier card-hover">
              <h3 class="h5">Zakat</h3>
              <p class="small text-muted mb-0">Held in a separate Zakat-eligible fund with separate reporting.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="support-tier card-hover">
              <h3 class="h5">Sadaqah</h3>
              <p class="small text-muted mb-0">General voluntary giving for access support and neighbourhood outreach.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="support-tier card-hover">
              <h3 class="h5">Sponsor a vaccination</h3>
              <p class="small text-muted mb-0">A dedicated gift toward access costs for one child's vaccination journey.
              </p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="support-tier card-hover">
              <h3 class="h5">Where needed most</h3>
              <p class="small text-muted mb-0">Lets the team direct support to the most urgent access needs.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--alt" aria-labelledby="giveTitle">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="form-panel">
              <h2 id="giveTitle" class="h4 mb-1">Make a gift</h2>
              <p class="text-muted small mb-3">Choose a fund and complete your donation.</p>

              <form id="donationForm" novalidate>
                <fieldset class="mb-4">
                  <legend class="h5">Giving type</legend>
                  <div class="d-flex flex-wrap gap-3">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="frequency" id="frequencyOnce" value="one-time"
                        checked>
                      <label class="form-check-label" for="frequencyOnce">One-time</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="frequency" id="frequencyMonthly"
                        value="monthly">
                      <label class="form-check-label" for="frequencyMonthly">Monthly</label>
                    </div>
                  </div>
                </fieldset>

                <fieldset class="mb-4">
                  <legend class="h5">Amount</legend>
                  <div class="amount-chips mb-3">
                    <div class="amount-chip">
                      <input type="radio" name="presetAmount" id="amount500" value="500">
                      <label for="amount500">Rs 500</label>
                    </div>
                    <div class="amount-chip">
                      <input type="radio" name="presetAmount" id="amount1000" value="1000" checked>
                      <label for="amount1000">Rs 1,000</label>
                    </div>
                    <div class="amount-chip">
                      <input type="radio" name="presetAmount" id="amount5000" value="5000">
                      <label for="amount5000">Rs 5,000</label>
                    </div>
                    <div class="amount-chip">
                      <input type="radio" name="presetAmount" id="amount25000" value="25000">
                      <label for="amount25000">Rs 25,000</label>
                    </div>
                  </div>
                  <label class="form-label" for="donationCustomAmount">Or enter a custom amount (PKR)</label>
                  <div class="input-group">
                    <span class="input-group-text">Rs</span>
                    <input class="form-control" type="number" id="donationCustomAmount" name="customAmount"
                      min="100" step="1" inputmode="numeric" placeholder="Minimum 100"
                      aria-describedby="donationAmountHelp">
                  </div>
                  <div class="form-text" id="donationAmountHelp">Minimum Rs 100. Select a preset or type your own
                    amount.</div>
                  <div class="form-text text-danger" id="donationAmountError" hidden>Enter an amount of at least Rs 100.
                  </div>
                </fieldset>

                <fieldset class="mb-4">
                  <legend class="h5">Fund</legend>
                  <label class="form-label" for="donationFund">Choose a fund</label>
                  <select class="form-select" id="donationFund" name="fund">
                    <option value="Where needed most">Where needed most</option>
                    <option value="Zakat">Zakat (separate fund)</option>
                    <option value="Sadaqah">Sadaqah</option>
                    <option value="Sponsor a child's vaccination">Sponsor a child's vaccination</option>
                  </select>
                </fieldset>

                <fieldset class="mb-4">
                  <legend class="h5">Your details</legend>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="donorName">Full name <span aria-hidden="true">*</span></label>
                      <input class="form-control" type="text" id="donorName" name="donorName" autocomplete="name"
                        required>
                      <div class="invalid-feedback">Enter your name.</div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="donorEmail">Email <span aria-hidden="true">*</span></label>
                      <input class="form-control" type="email" id="donorEmail" name="email" autocomplete="email"
                        required>
                      <div class="invalid-feedback">Enter a valid email address.</div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="donationPaymentMethod">Payment method</label>
                      <select class="form-select" id="donationPaymentMethod" name="paymentMethod" required>
                        <option value="card">Card</option>
                        <option value="bank">Bank transfer</option>
                        <option value="cash">Cash at office</option>
                        <option value="mobile">Mobile wallet</option>
                      </select>
                      <div class="invalid-feedback">Choose a payment method.</div>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                      <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="donationAnonymous" name="anonymous">
                        <label class="form-check-label" for="donationAnonymous">Give anonymously</label>
                      </div>
                    </div>
                  </div>
                </fieldset>

                <div class="visually-hidden" aria-hidden="true">
                  <label for="donationWebsite">Leave this field empty</label>
                  <input type="text" id="donationWebsite" name="website" data-honeypot tabindex="-1"
                    autocomplete="off">
                </div>

                <button class="btn btn-accent btn-lg" type="submit">
                  <i class="bi bi-heart" aria-hidden="true"></i> Continue
                </button>
                <p class="form-privacy-note mb-0 mt-3">Payments are processed securely.</p>
              </form>

              <div class="confirmation-panel mt-3" id="donationConfirmation" hidden>
                <h2 class="h4" id="donationConfirmationTitle" tabindex="-1">Gift summary</h2>
                <div id="donationConfirmationText"></div>
                <button class="btn btn-sm btn-ghost mt-3" type="button" id="donationReset">Make another gift</button>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <aside class="donation-summary" aria-labelledby="summaryTitle">
              <h2 id="summaryTitle" class="h5">Your gift</h2>
              <p class="summary-amount mb-1" id="summaryAmount">Rs 1,000</p>
              <p class="small text-muted mb-3"><span id="summaryFrequency">One-time gift</span> · <span
                  id="summaryFund">Where needed most</span></p>
              <p class="small" id="summaryNote">Your gift could support transport help, reminders and volunteer
                follow-up.</p>
              <hr>
              <p class="small mb-2"><strong>Zakat transparency</strong></p>
              <p class="small text-muted mb-2">Zakat gifts are kept in a separate fund and reported separately.</p>
              <span class="small text-muted">Audit and annual report link:</span>
            </aside>
          </div>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="trustTitle">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-8">
            <h2 id="trustTitle" class="h3">Where your money goes</h2>
            <p class="text-muted">Your support helps fund transport support, outreach days, volunteer training,
              reminders, and core coordination.</p>
            <div class="callout">
              <p class="small mb-0"><strong></strong> Registration number, audit firm, tax status and Zakat eligibility
                statements must be supplied and legally reviewed before any real fundraising.</p>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h3 class="h5">Prefer a bank transfer?</h3>
                <p class="small text-muted mb-1">Bank:</p>
                <p class="small text-muted mb-1">Account title: Hamdam Child Health Alliance</p>
                <p class="small text-muted mb-1">Account number:</p>
                <p class="small text-muted mb-0">IBAN:</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
