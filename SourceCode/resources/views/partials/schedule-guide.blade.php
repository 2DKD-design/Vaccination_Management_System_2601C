<section class="section" aria-labelledby="scheduleGuideTitle">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-8">
        <h2 id="scheduleGuideTitle">Keep each visit on track</h2>
        <p class="lead">A vaccination card helps your family and care team keep a clear record of the doses your child has received.</p>
        <div class="row g-3 mt-2">
          @foreach ([
            ['Bring the record', 'Take your child\'s vaccination card to every visit, even if some details are missing.'],
            ['Ask what\'s next', 'Ask the health professional which vaccines are due and when to return.'],
            ['Update the card', 'After each visit, check that the dose and next appointment are recorded.'],
          ] as [$title, $text])
            <div class="col-md-4">
              <article class="card h-100">
                <div class="card-body">
                  <span class="step-number">{{ $loop->iteration }}</span>
                  <h3 class="h5">{{ $title }}</h3>
                  <p class="small text-muted mb-0">{{ $text }}</p>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
      <aside class="col-lg-4">
        <div class="card mb-3">
          <div class="card-body">
            <span class="icon-badge"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
            <h2 class="h5">Missed a visit?</h2>
            <p class="text-muted small">Contact a qualified health professional. They can review the vaccination record and advise on the next step.</p>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('find-hospital') }}">Find a hospital</a>
          </div>
        </div>
        <div class="callout">
          <p class="small mb-0"><strong>Remember:</strong> vaccination guidance can change. Confirm the latest recommendations with your healthcare provider.</p>
        </div>
      </aside>
    </div>
  </div>
</section>
