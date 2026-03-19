function validateForm() {
    const fields = ['firstName', 'lastName', 'phone', 'email'];
    let isValid  = true;

    fields.forEach(id => {
        const input = document.getElementById(id);
        const error = document.getElementById(`e-${id}`);
        const value = input.value.trim();

        let hasError = !value;

        if (id === 'firstName' || id === 'lastName') {
            if (value && (!/^[a-zA-Zа-яА-ЯіІїЇєЄёЁ\s'-]+$/.test(value) || value.length > 14)) {
                hasError = true;
                error.textContent = 'Only letters, max 14 characters';
            } else {
                error.textContent = 'Required field';
            }
        }

        if (id === 'phone') {
            const digits = value.replace(/\D/g, '');
            if (value && (digits.length < 10 || digits.length > 13)) {
                hasError = true;
                error.textContent = 'Enter a valid phone number';
            } else {
                error.textContent = 'Required field';
            }
        }

        if (id === 'email' && value) {
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                hasError = true;
            }
        }

        input.classList.toggle('err', hasError);
        error.classList.toggle('show', hasError);
        if (hasError) isValid = false;
    });

    return isValid;
}

async function submitLead() {
    if (!validateForm()) return;

    const btn = document.getElementById('subBtn');
    const msg = document.getElementById('fmsg');

    btn.disabled    = true;
    btn.textContent = 'Sending…';
    msg.className   = 'fmsg';
    msg.style.display = 'none';

    try {
        let phone = document.getElementById('phone').value.trim();
        if (phone.startsWith('0')) {
            phone = '+44' + phone.slice(1);
        } else if (!phone.startsWith('+')) {
            phone = '+44' + phone;
        }

        const data = await API.addLead({
            firstName : document.getElementById('firstName').value.trim(),
            lastName  : document.getElementById('lastName').value.trim(),
            phone,
            email     : document.getElementById('email').value.trim(),
        });

        if (data.status === true || data.status === 'true') {
            msg.className     = 'fmsg ok';
            msg.textContent   = `✓ Account created! ID: ${data.id}. Welcome to LandLead!`;
            msg.style.display = 'block';
            ['firstName', 'lastName', 'phone', 'email'].forEach(id => {
                document.getElementById(id).value = '';
                document.getElementById(id).classList.remove('err');
            });
        } else {
            msg.className     = 'fmsg bad';
            msg.textContent   = `✗ Error: ${data.error || 'Unknown error'}`;
            msg.style.display = 'block';
        }

    } catch {
        msg.className     = 'fmsg bad';
        msg.textContent   = '✗ Network error. Please try again.';
        msg.style.display = 'block';
    }

    btn.disabled    = false;
    btn.textContent = 'Start Playing Now';
}

document.addEventListener('DOMContentLoaded', () => {
    const nameFields = ['firstName', 'lastName'];

    nameFields.forEach(id => {
        const input = document.getElementById(id);

        input.setAttribute('maxlength', '14');

        input.addEventListener('keypress', e => {
            if (/\d/.test(e.key)) e.preventDefault();
        });

        input.addEventListener('blur', validateForm);
    });

    const phoneInput = document.getElementById('phone');
    phoneInput.setAttribute('maxlength', '13');

    phoneInput.addEventListener('keypress', e => {
        if (!/[\d+\-\s()]/.test(e.key)) e.preventDefault();
    });

    document.getElementById('email').addEventListener('blur', validateForm);
});
