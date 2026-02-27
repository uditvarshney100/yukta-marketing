const modal = document.getElementById('loginModal');
const openBtn = document.getElementById('openLogin');
const closeBtn = document.getElementById('closeLogin');
const requestForm = document.getElementById('otpRequestForm');
const verifyForm = document.getElementById('otpVerifyForm');
const statusText = document.getElementById('status');
const emailInput = document.getElementById('email');
const otpInput = document.getElementById('otp');
const basePath = (window.APP_BASE_PATH || '').replace(/\/$/, '');

function apiUrl(path) {
  const normalized = path.startsWith('/') ? path : `/${path}`;
  return `${basePath}${normalized}`;
}

if (openBtn) {
  openBtn.addEventListener('click', () => modal.classList.remove('hidden'));
  closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
}

async function postJson(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
  });
  return res.json();
}

requestForm?.addEventListener('submit', async (e) => {
  e.preventDefault();
  statusText.textContent = 'Sending OTP...';
  const email = emailInput.value.trim();
  const data = await postJson(apiUrl('/api/request-otp.php'), { email });
  statusText.textContent = data.message;
  if (data.ok) {
    verifyForm.classList.remove('hidden');
    otpInput.focus();
  }
});

verifyForm?.addEventListener('submit', async (e) => {
  e.preventDefault();
  statusText.textContent = 'Verifying OTP...';
  const email = emailInput.value.trim();
  const otp = otpInput.value.trim();
  const data = await postJson(apiUrl('/api/verify-otp.php'), { email, otp });
  statusText.textContent = data.message;
  if (data.ok) {
    setTimeout(() => window.location.reload(), 500);
  }
});
