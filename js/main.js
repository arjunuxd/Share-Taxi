/**
 * main.js - Share Taxi JavaScript
 * Handles UI interactions and form enhancements
 */

document.addEventListener('DOMContentLoaded', function () {

  // ---- Auto-dismiss alerts after 4 seconds ----
  const alerts = document.querySelectorAll('.alert-custom');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });

  // ---- Ride filter / search ----
  const searchInput = document.getElementById('rideSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const query = this.value.toLowerCase().trim();
      const rideCards = document.querySelectorAll('.ride-card');
      let visible = 0;

      rideCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(query)) {
          card.style.display = '';
          visible++;
        } else {
          card.style.display = 'none';
        }
      });

      // Show no-results message
      const noResult = document.getElementById('noRidesMsg');
      if (noResult) noResult.style.display = visible === 0 ? 'block' : 'none';
    });
  }

  // ---- Set minimum date for ride date input ----
  const dateInput = document.getElementById('ride_date');
  if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);
  }

  // ---- Confirm before booking ----
  const bookingForms = document.querySelectorAll('.booking-form');
  bookingForms.forEach(form => {
    form.addEventListener('submit', function (e) {
      const confirmed = confirm('Confirm your booking for this ride?');
      if (!confirmed) e.preventDefault();
    });
  });

  // ---- Seat counter validation ----
  const seatsInput = document.getElementById('seats_booked');
  const maxSeats = document.getElementById('maxSeats');
  if (seatsInput && maxSeats) {
    const max = parseInt(maxSeats.value);
    seatsInput.setAttribute('max', max);
    seatsInput.addEventListener('input', function () {
      if (parseInt(this.value) > max) {
        this.value = max;
        showToast(`Maximum ${max} seat(s) available`);
      }
      if (parseInt(this.value) < 1) this.value = 1;
    });
  }

  // ---- Simple toast notification ----
  function showToast(msg) {
    const toast = document.createElement('div');
    toast.textContent = msg;
    Object.assign(toast.style, {
      position: 'fixed', bottom: '24px', right: '24px',
      background: '#1a1a2e', color: '#fff',
      padding: '12px 22px', borderRadius: '8px',
      fontFamily: "'DM Sans', sans-serif",
      fontSize: '0.9rem', fontWeight: '500',
      boxShadow: '0 4px 20px rgba(0,0,0,0.25)',
      zIndex: '9999', opacity: '0',
      transition: 'opacity 0.3s, transform 0.3s',
      transform: 'translateY(10px)'
    });
    document.body.appendChild(toast);
    requestAnimationFrame(() => {
      toast.style.opacity = '1';
      toast.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  }

  // ---- Highlight active nav link ----
  const currentPage = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-link').forEach(link => {
    if (link.getAttribute('href') === currentPage) {
      link.classList.add('active');
    }
  });

});
