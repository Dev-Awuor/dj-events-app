// Genre filter
function filterGenre(genre, btn) {
  document.querySelectorAll('.filters button').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  document.querySelectorAll('.card').forEach(card => {
    if (genre === 'all' || card.dataset.genre === genre) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}

// Modal Functions
function openBookingModal(eventId, eventName) {
    const modal = document.getElementById('bookingModal');
    document.getElementById('modalEventId').value = eventId;
    document.getElementById('modalEventName').value = eventName;
    document.getElementById('modalEventTitle').innerText = `Book: ${eventName}`;
    modal.style.display = 'flex';
}

function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('bookingModal');
    if (event.target === modal) {
        closeBookingModal();
    }
}

// Modal form validation & Perceived Functionality
function validateModalBooking() {
  const name  = document.getElementById('modalName').value.trim();
  const email = document.getElementById('modalEmail').value.trim();
  const btn   = document.getElementById('modalSubmitBtn');

  if (!name) { alert('Please enter your full name.'); return false; }
  if (!email || !email.includes('@')) { alert('Please enter a valid email.'); return false; }

  // Perceived Functionality
  btn.innerHTML = 'Processing Ticket... ⏳';
  btn.style.pointerEvents = 'none'; 
  btn.style.opacity = '0.8';

  return true; 
}