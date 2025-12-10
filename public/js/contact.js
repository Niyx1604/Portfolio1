document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const submitBtn = form.querySelector('.submit-btn');
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const data = {
      name: form.querySelector('#name').value,
      email: form.querySelector('#email').value,
      message: form.querySelector('#message').value,
    };
    submitBtn.textContent = 'Sending...';
    submitBtn.disabled = true;
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify(data),
      });
      const json = await res.json();
      if (!res.ok || !json.ok) throw new Error(json.error || 'Failed');
      submitBtn.textContent = 'Message Sent! ✓';
      setTimeout(() => { form.reset(); submitBtn.textContent = 'Send Message'; submitBtn.disabled = false; }, 1500);
    } catch (err) {
      alert('Submission failed. Please try again.');
      submitBtn.textContent = 'Send Message';
      submitBtn.disabled = false;
    }
  });
});

