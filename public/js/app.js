// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    field.type = field.type === 'password' ? 'text' : 'password';
}

// Role selector on register page
function selectRole(btn, role) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('roleInput').value = role;

    const patientFields = document.getElementById('patient-fields');
    const doctorFields  = document.getElementById('doctor-fields');
    if (!patientFields || !doctorFields) return;

    if (role === 'Patient') {
        patientFields.style.display = '';
        doctorFields.style.display  = 'none';
    } else {
        patientFields.style.display = 'none';
        doctorFields.style.display  = '';
    }
}

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (!nav) return;
    nav.style.boxShadow = window.scrollY > 10
        ? '0 4px 24px rgba(13,33,54,.12)'
        : '0 2px 12px rgba(13,33,54,.07)';
});