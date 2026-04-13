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

// Booking form validation
function validateBooking() {
  const name  = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const msg   = document.getElementById('message').value.trim();

  if (!name) { alert('Please enter your full name.'); return false; }
  if (!email || !email.includes('@')) { alert('Please enter a valid email.'); return false; }
  if (!msg) { alert('Please include a message.'); return false; }
  return true;
}
