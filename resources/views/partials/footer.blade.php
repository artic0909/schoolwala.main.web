    <!-- App Promotion Section -->
    <section class="app-section">
      <div
        class="container app-flex"
        style="
          display: flex;
          justify-content: space-between;
          align-items: center;
        ">
        <!-- Left Content -->
        <div class="app-content">
          <h2>Learning At Your Pace<br />Anytime, Anywhere</h2>
          <p>Download the SchoolWala App - India's Popular Learning Platform</p>
          <a href="https://play.google.com/store/apps/details?id=com.schoolwala.schoolwalaapp&pcampaignid=web_share" target="_blank" rel="noopener noreferrer">
            <img
              src="{{ asset('./img/play.png') }}"
              alt="Get Schoolwala App on Google Play"
              class="play-btn2"
              style="border-radius: 5px" />
          </a>
        </div>

        <!-- Right Images -->
        <div class="app-images">
          <img
            src="{{ asset('./img/mobile-ad-strip.png') }}"
            alt="Schoolwala Mobile App Preview"
            class="phone phone-front" />
        </div>
      </div>
    </section>

    <style>
      .sw-footer {
        background: #0f172a;
        color: #cbd5e1;
        padding: 56px 0 26px;
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        border-top: 4px solid #ff8a00;
      }

      .sw-footer-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 20px;
      }

      .sw-footer-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 36px;
        padding-bottom: 36px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
      }

      .sw-footer-brand-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
      }

      .sw-footer-logo {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: #ffffff;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }

      .sw-footer-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }

      .sw-footer-title {
        font-family: 'Baloo 2', cursive;
        font-size: 1.55rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
      }

      .sw-footer-tagline {
        font-size: 0.82rem;
        color: #fbbf24;
        font-weight: 600;
        letter-spacing: 0.4px;
      }

      .sw-footer-desc {
        font-size: 0.9rem;
        line-height: 1.65;
        color: #94a3b8;
        margin-bottom: 18px;
      }

      .sw-footer-boards-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
      }

      .sw-board-chip {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        background: rgba(255, 138, 0, 0.14);
        border: 1px solid rgba(255, 138, 0, 0.35);
        color: #fdba74;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
      }

      .sw-board-chip:hover {
        background: #ff8a00;
        color: #ffffff;
      }

      .sw-footer-heading {
        font-family: 'Baloo 2', cursive;
        font-size: 1.15rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 14px;
        position: relative;
        padding-bottom: 8px;
      }

      .sw-footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 32px;
        height: 2.5px;
        background: #ff8a00;
        border-radius: 2px;
      }

      .sw-footer-nav {
        display: flex;
        flex-direction: column;
        gap: 9px;
      }

      .sw-footer-nav a {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.18s ease, transform 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
      }

      .sw-footer-nav a:hover {
        color: #ff9f2e;
        transform: translateX(3px);
      }

      .sw-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 22px;
        font-size: 0.86rem;
        color: #94a3b8;
      }

      .sw-social-links {
        display: flex;
        align-items: center;
        gap: 12px;
      }

      .sw-social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.08);
        transition: transform 0.2s ease, background 0.2s ease;
      }

      .sw-social-links a:hover {
        transform: translateY(-2px);
        background: #ff8a00;
      }

      .sw-social-links img {
        width: 22px;
        height: 22px;
        object-fit: contain;
      }

      @media (max-width: 991.98px) {
        .sw-footer-grid {
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 28px;
        }
      }

      @media (max-width: 575.98px) {
        .sw-footer {
          padding: 40px 0 22px;
        }

        .sw-footer-grid {
          grid-template-columns: 1fr;
          gap: 24px;
        }

        .sw-footer-bottom {
          flex-direction: column;
          text-align: center;
        }
      }
    </style>

    @php
      $footerBoards = \App\Models\Board::orderBy('name')->get();
      $tuitionRoute = auth()->guard('student')->check()
        ? route('student.school-tuitions.view')
        : route('student.school-tuitions');
    @endphp

    <footer class="sw-footer" itemscope itemtype="https://schema.org/EducationalOrganization">
      <div class="sw-footer-container">
        <div class="sw-footer-grid">
          <!-- Column 1: Brand & SEO Summary -->
          <div>
            <div class="sw-footer-brand-row">
              <div class="sw-footer-logo">
                <img src="{{ asset('img/logo.png') }}" alt="Schoolwala Logo" itemprop="logo" />
              </div>
              <div>
                <div class="sw-footer-title" itemprop="name">Schoolwala</div>
                <div class="sw-footer-tagline">Education For All</div>
              </div>
            </div>

            <p class="sw-footer-desc" itemprop="description">
              Schoolwala is an affordable online school tuition platform offering board-aligned video lessons, chapter-wise study notes, and interactive practice tests for students across Bengali Medium, CBSE, ICSE, and State Boards.
            </p>

            @if($footerBoards->count() > 0)
            <div class="sw-footer-boards-tags" aria-label="Supported Education Boards">
              @foreach($footerBoards as $board)
                <a href="{{ $tuitionRoute }}" class="sw-board-chip" title="{{ $board->name }} Online Tuition">
                  {{ $board->name }}
                </a>
              @endforeach
            </div>
            @endif
          </div>

          <!-- Column 2: Boards & Tuition -->
          <nav aria-label="Courses and Boards">
            <h3 class="sw-footer-heading">Courses &amp; Boards</h3>
            <div class="sw-footer-nav">
              <a href="{{ $tuitionRoute }}">All School Tuitions</a>
              @foreach($footerBoards->take(5) as $board)
                <a href="{{ $tuitionRoute }}">{{ $board->name }} Classes</a>
              @endforeach
              @guest
                <a href="{{ route('student.contact-us') }}">Book a Free Demo</a>
              @endguest
              @auth
                <a href="{{ route('student.contact-us.view') }}">Book a Free Demo</a>
              @endauth
            </div>
          </nav>

          <!-- Column 3: Quick Links -->
          <nav aria-label="Student Quick Links">
            <h3 class="sw-footer-heading">Quick Links</h3>
            <div class="sw-footer-nav">
              @guest
                <a href="{{ route('student.about.view') }}">About Us</a>
                <a href="{{ route('student.blogs') }}">Educational Blogs</a>
                <a href="{{ route('student.student-login') }}">Student Login</a>
                <a href="{{ route('student.student-register') }}">Create Student Account</a>
                <a href="{{ route('student.contact-us') }}">Fee Waiver Request</a>
                <a href="{{ route('student.contact-us') }}">Contact Support</a>
              @endguest
              @auth
                <a href="{{ route('student.about-us.view') }}">About Us</a>
                <a href="{{ route('student.blogs') }}">Educational Blogs</a>
                <a href="{{ route('student.my-class') }}">My Class</a>
                <a href="{{ route('student.student-profile') }}">My Profile</a>
                <a href="{{ route('student.contact-us.view') }}">Fee Waiver Request</a>
                <a href="{{ route('student.contact-us.view') }}">Contact Support</a>
              @endauth
            </div>
          </nav>

          <!-- Column 4: Policies & App -->
          <nav aria-label="Legal and Policies">
            <h3 class="sw-footer-heading">Policies &amp; Help</h3>
            <div class="sw-footer-nav">
              @guest
                <a href="{{ route('student.privacy.view') }}">Privacy Policy</a>
                <a href="{{ route('student.terms-and-conditions.view') }}">Terms &amp; Conditions</a>
                <a href="{{ route('student.refund-policy.view') }}">Refund Policy</a>
              @endguest
              @auth
                <a href="{{ route('student.privacy-policy.view') }}">Privacy Policy</a>
                <a href="{{ route('student.terms-and-conditions.auth.view') }}">Terms &amp; Conditions</a>
                <a href="{{ route('student.refund-policy.auth.view') }}">Refund Policy</a>
              @endauth
              <a href="https://play.google.com/store/apps/details?id=com.schoolwala.schoolwalaapp&pcampaignid=web_share" target="_blank" rel="noopener noreferrer">
                Download Android App
              </a>
            </div>
          </nav>
        </div>

        <div class="sw-footer-bottom">
          <p class="mb-0">&copy; {{ date('Y') }} Schoolwala. All rights reserved. Education For All.</p>
          <div class="sw-social-links" aria-label="Social Media Links">
            <a href="https://www.facebook.com/share/1CdNzMEzaM/" target="_blank" rel="noopener noreferrer" aria-label="Schoolwala on Facebook">
              <img src="{{ asset('img/facebook.png') }}" alt="Facebook" />
            </a>
            <a href="https://www.instagram.com/schoolwala_official" target="_blank" rel="noopener noreferrer" aria-label="Schoolwala on Instagram">
              <img src="{{ asset('img/instagram.png') }}" alt="Instagram" />
            </a>
            <a href="https://www.youtube.com/@schoolwalainfo/featured" target="_blank" rel="noopener noreferrer" aria-label="Schoolwala on YouTube">
              <img src="{{ asset('img/social.png') }}" alt="YouTube" />
            </a>
          </div>
        </div>
      </div>
    </footer>
