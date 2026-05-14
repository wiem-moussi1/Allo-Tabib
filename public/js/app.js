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

    const roleInput = document.getElementById('roleInput');
    if (roleInput) roleInput.value = role;

    // Register page (IDs avec tirets)
    const patientFieldsDash = document.getElementById('patient-fields');
    const doctorFieldsDash  = document.getElementById('doctor-fields');
    if (patientFieldsDash && doctorFieldsDash) {
        patientFieldsDash.style.display = role === 'Patient' ? '' : 'none';
        doctorFieldsDash.style.display  = role === 'Doctor'  ? '' : 'none';
    }

    // Admin modal (IDs camelCase)
    const patientFieldsCamel = document.getElementById('patientFields');
    const doctorFieldsCamel  = document.getElementById('doctorFields');
    if (patientFieldsCamel) patientFieldsCamel.classList.toggle('hidden', role !== 'Patient');
    if (doctorFieldsCamel)  doctorFieldsCamel.classList.toggle('hidden',  role !== 'Doctor');

    // required dynamique sur spécialité
    const speciality = document.getElementById('speciality');
    if (speciality) speciality.required = (role === 'Doctor');
}

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (!nav) return;
    nav.style.boxShadow = window.scrollY > 10
        ? '0 4px 24px rgba(13,33,54,.12)'
        : '0 2px 12px rgba(13,33,54,.07)';
});