 <footer class="site-footer">
   <div class="container">
     <div class="row g-4">
       <div class="col-lg-4">
         <a class="navbar-brand mb-3" href="{{ route('home') }}" aria-label="Hamdam Child Health Alliance home">
           <svg class="brand-mark" viewBox="0 0 64 64" aria-hidden="true">
             <path d="M32 5 52 13v18c0 14-9 23-20 28C21 54 12 45 12 31V13Z" fill="none" stroke="#E8E3D8"
               stroke-width="3.5" stroke-linejoin="round" />
             <path d="M21 37c0-7 4.9-12 11-12s11 5 11 12" fill="none" stroke="#9FC0A4" stroke-width="3"
               stroke-linecap="round" />
             <circle cx="32" cy="30" r="4.2" fill="#D49A57" />
             <path d="M19 44c3.2-4.6 7.9-7 13-7s9.8 2.4 13 7" fill="none" stroke="#E8E3D8" stroke-width="3"
               stroke-linecap="round" />
           </svg>
           <span>
             <span class="brand-name">Hamdam</span>
             <span class="brand-sub">Child Health Alliance</span>
           </span>
         </a>
         <p>Connecting families in Karachi with vaccination services, partner hospitals, and neighbourhood support.</p>
       </div>
       <div class="col-6 col-lg-2">
         <p class="footer-heading">Parents</p>
         <ul class="footer-links">
           <li><a href="{{ route('find-hospital') }}">Find a hospital</a></li>
           <li><a href="{{ route('schedule') }}">Schedule</a></li>
           <li><a href="{{ route('login.parent') }}">Parent login</a></li>
           <li><a href="{{ route('register.parent') }}" data-bs-toggle="modal" data-bs-target="#registerChoiceModal"
               aria-haspopup="dialog">Register</a></li>
         </ul>
       </div>
       <div class="col-6 col-lg-2">
         <p class="footer-heading">Partners</p>
         <ul class="footer-links">
           <li><a href="{{ route('hospitals') }}">For hospitals</a></li>
           <li><a href="{{ route('register.hospital') }}#apply">Join the network</a></li>
           <li><a href="{{ route('login.hospital') }}">Hospital sign in</a></li>
           <li><a href="{{ route('about') }}">About HCHA</a></li>
         </ul>
       </div>
       <div class="col-lg-4">
         <p class="footer-heading">Contact</p>
         <ul class="footer-links">
           <li><a href="tel:+923000000000"><i class="bi bi-telephone me-2" aria-hidden="true"></i>+92 300 0000000</a>
           </li>
           <li><a href="mailto:partners@example.org"><i class="bi bi-envelope me-2"
                 aria-hidden="true"></i>partners@example.org</a></li>
           <li><span class="text-muted small">Karachi, Pakistan</span></li>
         </ul>
       </div>
     </div>
     <div class="footer-meta d-flex flex-wrap justify-content-between gap-2">
       <span>&copy; <span data-current-year>2026</span> Hamdam Child Health Alliance.</span>
       <span class="footer-auth-links"><a href="{{ route('login.parent') }}">Parent login</a> <a href="{{ route('login.hospital') }}">Hospital sign
           in</a></span>
     </div>
   </div>
 </footer>
