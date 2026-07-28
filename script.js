// Set current year in footer
const year = new Date().getFullYear();
const footerTarget = document.querySelector(".footer-bottom p");
if (footerTarget) {
  footerTarget.innerHTML = `© ${year} Akruti Developer. All Rights Reserved.`;
}

console.log('Script loaded successfully!');

function whenReady(fn) {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', fn);
  } else {
    fn();
  }
}

// Show/hide agent message based on user type selection
whenReady(function () {

  const userType = document.getElementById('user-type');
  const agentBox = document.getElementById('agent-message');

  if (!userType || !agentBox) return;

  function toggleAgentBox() {
    const value = userType.value.trim().toLowerCase();

    if (value === 'agent') {
      agentBox.style.display = 'block';   // ✅ force show
    } else {
      agentBox.style.display = 'none';    // ❌ hide
    }
  }

  userType.addEventListener('change', toggleAgentBox);
  userType.addEventListener('input', toggleAgentBox); // 🔥 extra safety

  toggleAgentBox(); // run on load

  // AJAX Form Submit
  var form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var btn = this.querySelector('.submit-btn');
      btn.textContent = 'Sending...';
      btn.disabled = true;

      var formData = new FormData(this);

      fetch('send-contact-mail.php', {
        method: 'POST',
        body: formData
      })
        .then(function (res) { return res.text(); })
        .then(function (text) {
          if (text.startsWith('success:')) {
            form.reset();
            if (agentBox) agentBox.style.display = 'none';
            btn.textContent = 'Submit';
            btn.disabled = false;
            alert('Enquiry details submitted successfully!');
          } else {
            var msg = text.replace('error:', '');
            btn.textContent = 'Submit';
            btn.disabled = false;
            alert(msg || 'Something went wrong. Please try again.');
          }
        })
        .catch(function () {
          btn.textContent = 'Submit';
          btn.disabled = false;
          alert('Network error. Please try again.');
        });
    });
  }

});

// ── Home Hero section animation timeline ──────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const heading1 = document.querySelector('.hero-heading-primary');
  const heading2 = document.querySelector('.hero-heading-secondary');
  const logoLeft = document.getElementById('logoLeft');
  const logoRight = document.getElementById('logoRight');
  const vDivider = document.getElementById('vDivider');
  const heroVideo = document.querySelector('.hero-video');
  const heroLogoStage = document.querySelector('.hero-logo-stage');
  const heroBottomContent = document.querySelector('.hero-bottom-content');

  if (!heading1 || !heading2 || !logoLeft || !logoRight || !vDivider || !heroLogoStage || !heroBottomContent) return;

  let TOTAL_LOOP_MS = 20000;

  function instant(el, props) {
    el.style.transition = 'none';
    Object.assign(el.style, props);
  }

  function animate(el, transition, props) {
    el.style.transition = transition;
    Object.assign(el.style, props);
  }

  function reset() {
    instant(heading1, { opacity: '0', transform: 'translateY(18px)' });
    instant(heading2, { opacity: '0', transform: 'translateY(18px)' });
    instant(logoLeft, { opacity: '0', transform: 'translateX(0)' });
    instant(logoRight, { opacity: '0', transform: 'translateX(0)' });
    heroLogoStage.classList.remove('hidden');
    heroBottomContent.classList.remove('visible');
    vDivider.style.transition = 'none';
    vDivider.classList.remove('show');

    if (heroVideo) {
      heroVideo.currentTime = 0;
      heroVideo.play().catch(() => { });
    }
  }

  // adjust loop duration to match hero video duration when available
  if (heroVideo && heroVideo.duration && !isNaN(heroVideo.duration)) {
    TOTAL_LOOP_MS = Math.round(heroVideo.duration * 1000);
  } else if (heroVideo) {
    // if metadata not loaded yet, listen and update when available
    heroVideo.addEventListener('loadedmetadata', () => {
      if (heroVideo.duration && !isNaN(heroVideo.duration)) {
        TOTAL_LOOP_MS = Math.round(heroVideo.duration * 1000);
      }
    });
  }

  function run() {
    reset();

    const logoTranslateX = window.matchMedia('(max-width: 425px)').matches ? 90 : 130;

    // flush resets through render pipeline
    requestAnimationFrame(() => requestAnimationFrame(() => {
      // ── Logo Stage Animation: 0-9.5s ──

      // Step 1: Left logo fades in at center (0s, 2.5s)
      setTimeout(() => {
        animate(logoLeft, 'opacity 2.5s ease', { opacity: '1' });
      }, 0);

      // Step 2: Left logo slides left (1s, 3s)
      setTimeout(() => {
        animate(logoLeft, 'transform 3s cubic-bezier(0.25, 0.1, 0.1, 1)', { transform: `translateX(-${logoTranslateX}px)` });
      }, 1000);

      // Step 3: Right logo fades in at center (4.5s, 2.5s)
      setTimeout(() => {
        animate(logoRight, 'opacity 2.5s ease', { opacity: '1' });
      }, 4500);

      // Step 4: Right logo slides right + divider grows (5.5s, 3s)
      setTimeout(() => {
        animate(logoRight, 'transform 3s cubic-bezier(0.25, 0.1, 0.1, 1)', { transform: `translateX(${logoTranslateX}px)` });
        vDivider.style.transition = 'height 3s cubic-bezier(0.4,0,0.2,1), opacity 2s ease';
        vDivider.classList.add('show');
      }, 5500);

      // Step 5: Fade out logos (8.5s, 1s fade)
      setTimeout(() => {
        animate(logoLeft, 'opacity 1s ease', { opacity: '0' });
        animate(logoRight, 'opacity 1s ease', { opacity: '0' });
        vDivider.style.transition = 'opacity 1s ease';
        vDivider.classList.remove('show');
      }, 8500);

      // Step 6: Hide logo stage and show heading 1 (9.5s)
      setTimeout(() => {
        heroLogoStage.classList.add('hidden');
        heroBottomContent.classList.add('visible');
        animate(heading1, 'opacity 0.8s ease, transform 0.8s ease', { opacity: '1', transform: 'translateY(0)' });
      }, 9500);

      // Step 7: Fade out heading 1 (12.5s, 1s fade)
      setTimeout(() => {
        animate(heading1, 'opacity 1s ease, transform 1s ease', { opacity: '0', transform: 'translateY(18px)' });
      }, 12500);

      // Step 8: Show heading 2 (13.5s)
      setTimeout(() => {
        animate(heading2, 'opacity 0.8s ease, transform 0.8s ease', { opacity: '1', transform: 'translateY(0)' });
      }, 13500);

      // Step 9: Fade out heading 2 (16.5s, 1s fade)
      setTimeout(() => {
        animate(heading2, 'opacity 1s ease, transform 1s ease', { opacity: '0', transform: 'translateY(18px)' });
      }, 16500);

      // Loop restart
      setTimeout(run, TOTAL_LOOP_MS);
    }));
  }

  run();
});


// Discover button scroll to home-about section
whenReady(function () {
  const discoverButton = document.querySelector('.hero-scroll-hint');
  const homeAboutSection = document.getElementById('home-about');

  if (discoverButton && homeAboutSection) {
    discoverButton.style.cursor = 'pointer';
    discoverButton.addEventListener('click', function (event) {
      event.preventDefault();
      homeAboutSection.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
      window.location.hash = 'home-about';
    });
  }
});

// navbar scroll and mobile menu logic
// ── Scroll: shrink on scroll ──────────────────
const navbar = document.getElementById('navbar');
const navWrapper = document.getElementById('navWrapper');

window.addEventListener('scroll', () => {
  const scrolled = window.scrollY > 40;
  navbar.classList.toggle('scrolled', scrolled);
  navWrapper.classList.toggle('scrolled', scrolled);
}, { passive: true });

// ── Active link based on current page URL ─────
const navLinks = document.querySelectorAll('.nav-links a');
const currentPath = window.location.pathname;

navLinks.forEach(link => {
  const linkPath = new URL(link.href).pathname;

  // Exact match OR homepage fallback
  const isHome = (currentPath === '/' || currentPath === '/index.html') && (linkPath === '/' || linkPath === '/index.html');
  const isActive = isHome || (linkPath !== '/' && currentPath.startsWith(linkPath));

  link.classList.toggle('active', isActive);
});

// ── Mobile menu toggle ────────────────────────
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');

function toggleMenu(forceClose = false) {
  const isOpen = !forceClose && !mobileMenu.classList.contains('open');
  mobileMenu.classList.toggle('open', isOpen);
  hamburger.classList.toggle('open', isOpen);
  hamburger.setAttribute('aria-expanded', isOpen);
  mobileMenu.setAttribute('aria-hidden', !isOpen);
  document.body.style.overflow = isOpen ? 'hidden' : '';
}

hamburger.addEventListener('click', () => toggleMenu());
mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggleMenu(true)));
document.addEventListener('keydown', e => { if (e.key === 'Escape') toggleMenu(true); });


// ── Slideshow for home-about images with smooth zoom ────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const slides = document.querySelectorAll('.home-about-image-wrap .slide');
  if (slides.length > 1) {
    let currentIndex = 0;
    let animationId = null;

    // Easing function for smooth cubic-bezier effect
    function easeInOutCubic(t) {
      return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function animateZoom(element, duration = 2700) {
      let startTime = null;
      const startScale = 1;
      const endScale = 1.12;

      function frame(currentTime) {
        if (startTime === null) startTime = currentTime;
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easedProgress = easeInOutCubic(progress);
        const scale = startScale + (endScale - startScale) * easedProgress;

        element.style.transform = `scale(${scale})`;

        if (progress < 1) {
          animationId = requestAnimationFrame(frame);
        }
      }

      animationId = requestAnimationFrame(frame);
    }

    function changeSlide() {
      slides[currentIndex].classList.remove('active');
      slides[currentIndex].style.transform = 'scale(1)';
      currentIndex = (currentIndex + 1) % slides.length;
      slides[currentIndex].classList.add('active');
      animateZoom(slides[currentIndex]);
    }

    // Initial animation for first slide
    animateZoom(slides[currentIndex]);

    // Change slide every 5 seconds (3s static + 2.5s animation)
    setInterval(changeSlide, 5500);
  }
});
