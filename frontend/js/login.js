const adminRadio = document.getElementById('admin');
const userCreatorRadio = document.getElementById('user_creator');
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

[userCreatorRadio, adminRadio].forEach(radio => {
    radio.addEventListener('change', toggleAdminCode);
});