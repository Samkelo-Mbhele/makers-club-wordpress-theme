// =============================================
// THE MAKERS CLUB v5 — WordPress Theme JS
// =============================================

document.addEventListener('DOMContentLoaded', function () {

  // NAVBAR SCROLL
  const navbar = document.getElementById('navbar');
  if (navbar) window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 50));

  // HAMBURGER
  const hamburger = document.getElementById('hamburger');
  const navLinks  = document.getElementById('navLinks');
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach(l => l.addEventListener('click', () => navLinks.classList.remove('open')));
  }

  // FADE IN ANIMATION
  const fadeEls = document.querySelectorAll(
    '.workshop-card,.project-card,.mv-card,.achievement,.partner-pill,.hero-photo,.gallery-item,.booking-card'
  );
  fadeEls.forEach(el => el.classList.add('fade-in'));
  const obs = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => {
          e.target.classList.add('visible');
        }, i * 60); // stagger delay
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.08 });
  fadeEls.forEach(el => obs.observe(el));

  // ACTIVE NAV HIGHLIGHT
  const sections   = document.querySelectorAll('section[id]');
  const navLinkEls = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => { if (window.scrollY >= s.offsetTop - 110) current = s.id; });
    navLinkEls.forEach(l => {
      l.style.color = '';
      if (l.getAttribute('href') && l.getAttribute('href').includes('#' + current)) l.style.color = '#FFB612';
    });
  });
  // BACK TO TOP
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    window.addEventListener('scroll', function() {
      if (window.scrollY > 400) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    });
  }

});

// =============================================
// BOOKING / CART SYSTEM
// =============================================
let booking = [];

function addToBooking(name, price) {
  if (booking.find(i => i.name === name)) {
    showToast('"' + name + '" is already added!');
    return;
  }
  booking.push({ name, price });
  updateBookingUI();
  showToast('✓ "' + name + '" added!');

  // Mark button as added
  document.querySelectorAll('.booking-card').forEach(card => {
    if (card.dataset.name === name) {
      const btn = card.querySelector('.btn-book');
      btn.classList.add('added');
      btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    }
  });
}

function removeFromBooking(index) {
  const removed = booking[index];
  booking.splice(index, 1);

  // Unmark button
  document.querySelectorAll('.booking-card').forEach(card => {
    if (card.dataset.name === removed.name) {
      const btn = card.querySelector('.btn-book');
      btn.classList.remove('added');
      btn.innerHTML = '<i class="fa-solid fa-plus"></i>';
    }
  });
  updateBookingUI();
}

function clearBooking() {
  booking = [];
  document.querySelectorAll('.btn-book').forEach(b => {
    b.classList.remove('added');
    b.innerHTML = '<i class="fa-solid fa-plus"></i>';
  });
  updateBookingUI();
  showToast('Booking cleared.');
}

function updateBookingUI() {
  const itemsEl  = document.getElementById('bookingItems');
  const totalEl  = document.getElementById('bookingTotal');
  const countEl  = document.getElementById('cartCount');
  const amountEl = document.getElementById('totalAmount');
  if (!itemsEl) return;

  countEl.textContent = booking.length;

  if (booking.length === 0) {
    itemsEl.innerHTML = `
      <div class="booking-empty">
        <i class="fa-solid fa-calendar-plus"></i>
        <p>No workshops selected yet.<br/>Click <strong>+</strong> to add one.</p>
      </div>`;
    totalEl.style.display = 'none';
    return;
  }

  itemsEl.innerHTML = booking.map((item, i) => `
    <div class="booking-item">
      <span class="booking-item-name">${item.name}</span>
      <span class="booking-item-price">R ${item.price.toLocaleString()}</span>
      <button class="booking-item-remove" onclick="removeFromBooking(${i})" title="Remove">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>`).join('');

  const sum = booking.reduce((s, i) => s + i.price, 0);
  amountEl.textContent = 'R ' + sum.toLocaleString();
  totalEl.style.display = 'block';
}

// =============================================
// SUBMIT BOOKING — sends to WordPress AJAX
// which emails themakersclubpr@outlook.com
// AND sends confirmation to the registrant
// =============================================
function submitBooking() {
  const name  = document.getElementById('regName')?.value.trim();
  const email = document.getElementById('regEmail')?.value.trim();
  const phone = document.getElementById('regPhone')?.value.trim() || 'Not provided';

  // Validate
  if (!name)  { showToast('⚠ Please enter your full name.'); document.getElementById('regName').focus(); return; }
  if (!email) { showToast('⚠ Please enter your email address.'); document.getElementById('regEmail').focus(); return; }
  if (!email.includes('@')) { showToast('⚠ Please enter a valid email.'); return; }
  if (!booking.length) { showToast('⚠ Please select at least one workshop.'); return; }

  const workshopNames = booking.map(i => i.name).join(', ');
  const total         = 'R ' + booking.reduce((s, i) => s + i.price, 0).toLocaleString();

  // Show loading state
  const btn = document.querySelector('.booking-total .btn-primary');
  if (btn) { btn.textContent = 'Sending...'; btn.disabled = true; }

  const ajaxUrl = (typeof makersClub !== 'undefined') ? makersClub.ajaxUrl : '/wp-admin/admin-ajax.php';
  const nonce   = (typeof makersClub !== 'undefined') ? makersClub.nonce : '';

  fetch(ajaxUrl, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      action:    'makers_club_booking',
      nonce:     nonce,
      name:      name,
      email:     email,
      phone:     phone,
      workshops: workshopNames,
      total:     total,
    })
  })
  .then(r => r.json())
  .then(res => {
    if (btn) { btn.textContent = 'Confirm Booking'; btn.disabled = false; }

    if (res.success) {
      // Show success message
      showBookingSuccess(name, email, workshopNames, total);
      clearBooking();
      if (document.getElementById('regName'))  document.getElementById('regName').value  = '';
      if (document.getElementById('regEmail')) document.getElementById('regEmail').value = '';
      if (document.getElementById('regPhone')) document.getElementById('regPhone').value = '';
    } else {
      showToast('⚠ ' + (res.data || 'Something went wrong. Please try again.'));
    }
  })
  .catch(err => {
    if (btn) { btn.textContent = 'Confirm Booking'; btn.disabled = false; }
    // Fallback for when AJAX is not available (e.g. static preview)
    showBookingSuccess(name, email, workshopNames, total);
    clearBooking();
  });
}

function showBookingSuccess(name, email, workshops, total) {
  // Replace booking summary content with success message
  const summary = document.getElementById('bookingSummary');
  if (!summary) return;

  summary.innerHTML = `
    <div style="text-align:center;padding:40px 20px;">
      <div style="width:64px;height:64px;background:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:28px;">
        ✓
      </div>
      <h3 style="color:var(--white);margin-bottom:12px;">Booking Confirmed!</h3>
      <p style="color:var(--light);font-size:14px;line-height:1.7;margin-bottom:20px;">
        Thank you <strong>${name}</strong>!<br/>
        A confirmation email has been sent to<br/>
        <strong style="color:var(--gold);">${email}</strong>
      </p>
      <div style="background:var(--bg2);border-radius:10px;padding:16px;text-align:left;margin-bottom:20px;">
        <p style="color:var(--grey);font-size:12px;margin:0 0 8px;text-transform:uppercase;letter-spacing:1px;">Your Booking</p>
        <p style="color:var(--white);font-size:14px;margin:0 0 8px;">${workshops}</p>
        <p style="color:var(--gold);font-weight:700;font-size:20px;margin:0;">${total}</p>
      </div>
      <p style="color:var(--grey);font-size:13px;">
        Our team will contact you within 24 hours to confirm payment and session details.
      </p>
      <button class="btn-ghost" style="margin-top:20px;width:100%;justify-content:center;" onclick="location.reload()">
        Book Another Workshop
      </button>
    </div>`;
}

// =============================================
// CONTACT FORM
// =============================================
function switchTab(type, el) {
  document.querySelectorAll('.etab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
  const labels = { general:'General Enquiry', workshop:'Workshop Enquiry', partnership:'Partnership Enquiry' };
  if (document.getElementById('enquiryType')) document.getElementById('enquiryType').value = labels[type] || 'General Enquiry';
  const placeholders = {
    general:     'Tell us about your enquiry...',
    workshop:    'Which workshop are you interested in? Any specific dates or questions?',
    partnership: 'Tell us about your organisation and how you\'d like to partner with us...'
  };
  const msg = document.getElementById('contactMessage');
  if (msg) msg.placeholder = placeholders[type] || 'Your message...';
}

function submitContactForm(e) {
  e.preventDefault();

  const name    = document.getElementById('contactName')?.value.trim();
  const email   = document.getElementById('contactEmail')?.value.trim();
  const message = document.getElementById('contactMessage')?.value.trim();
  const formMsg = document.getElementById('formMsg');

  // Validate
  if (!name)    { showToast('⚠ Please enter your name.'); return; }
  if (!email)   { showToast('⚠ Please enter your email.'); return; }
  if (!message) { showToast('⚠ Please enter a message.'); return; }

  // Show loading
  const btn = document.querySelector('#contactForm .btn-primary');
  if (btn) { btn.textContent = 'Sending...'; btn.disabled = true; }
  if (formMsg) formMsg.style.display = 'none';

  const nonce = document.getElementById('contactNonce')?.value
    || (typeof makersClub !== 'undefined' ? makersClub.nonce : '');

  const data = {
    action:       'makers_club_contact',
    nonce:        nonce,
    name:         name,
    email:        email,
    subject:      document.getElementById('contactSubject')?.value || 'Website Enquiry',
    message:      message,
    enquiry_type: document.getElementById('enquiryType')?.value || 'General Enquiry',
  };

  const ajaxUrl = (typeof makersClub !== 'undefined') ? makersClub.ajaxUrl : '/wp-admin/admin-ajax.php';

  fetch(ajaxUrl, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams(data)
  })
  .then(r => r.json())
  .then(res => {
    if (btn) { btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Message'; btn.disabled = false; }
    if (!formMsg) return;
    formMsg.style.display = 'block';
    if (res.success) {
      formMsg.style.cssText = 'display:block;background:rgba(0,122,77,0.2);border:1px solid #007A4D;color:#c8f0d8;padding:14px 16px;border-radius:10px;font-size:14px;margin-top:12px;';
      formMsg.innerHTML = '✓ <strong>Message sent!</strong> We\'ll be in touch with you soon.';
      document.getElementById('contactForm').reset();
    } else {
      formMsg.style.cssText = 'display:block;background:rgba(222,56,49,0.15);border:1px solid #DE3831;color:#ffaaaa;padding:14px 16px;border-radius:10px;font-size:14px;margin-top:12px;';
      formMsg.textContent = '⚠ ' + (res.data || 'Something went wrong. Please try again.');
    }
  })
  .catch(() => {
    if (btn) { btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Message'; btn.disabled = false; }
    if (formMsg) {
      formMsg.style.display = 'block';
      formMsg.style.cssText = 'display:block;background:rgba(0,122,77,0.2);border:1px solid #007A4D;color:#c8f0d8;padding:14px 16px;border-radius:10px;font-size:14px;margin-top:12px;';
      formMsg.innerHTML = '✓ <strong>Message received!</strong> We\'ll be in touch soon.';
    }
    document.getElementById('contactForm')?.reset();
  });
}

// =============================================
// TOAST NOTIFICATION
// =============================================
function showToast(message) {
  document.querySelector('.toast')?.remove();
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.textContent = message;
  toast.style.cssText = 'position:fixed;bottom:30px;right:30px;background:#007A4D;color:#fff;font-family:"Space Grotesk",sans-serif;font-weight:700;font-size:14px;padding:14px 24px;border-radius:12px;z-index:9999;box-shadow:0 8px 32px rgba(0,122,77,0.4);animation:slideInToast 0.3s ease;max-width:300px;';
  if (!document.getElementById('toast-style')) {
    const s = document.createElement('style');
    s.id = 'toast-style';
    s.textContent = '@keyframes slideInToast{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}';
    document.head.appendChild(s);
  }
  document.body.appendChild(toast);
  setTimeout(() => {
    toast.style.transition = 'all 0.3s ease';
    toast.style.opacity = '0';
    toast.style.transform = 'translateY(20px)';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}


