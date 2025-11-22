const adminRadio = document.getElementById('admin');
const userRadio = document.getElementById('user');
const creatorRadio = document.getElementById('creator');
const adminCodeSection = document.getElementById('adminCodeSection');
const adminCodeInput = document.getElementById('adminCode');

function toggleAdminCode() {
    if (adminRadio.checked) {
        adminCodeSection.style.display = 'block';
        adminCodeInput.required = true;
    } else {
        adminCodeSection.style.display = 'none';
        adminCodeInput.required = false;
    }
}

toggleAdminCode();

[userRadio, creatorRadio, adminRadio].forEach(radio => {
    radio.addEventListener('change', toggleAdminCode);
});