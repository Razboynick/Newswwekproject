document.addEventListener('DOMContentLoaded', () => {
    const registrationForm = document.getElementById('registration-form');

    if (registrationForm) {
        registrationForm.addEventListener('submit', (event) => {
            let valid = true;
            const values = {
                ime: 'Unesite ime.',
                prezime: 'Unesite prezime.',
                username: 'Unesite korisničko ime.',
                pass: 'Lozinka mora imati barem 6 znakova.',
                passRep: 'Ponovite lozinku.',
            };

            document.querySelectorAll('.field-message').forEach((message) => {
                message.textContent = '';
            });
            registrationForm.querySelectorAll('.input-invalid').forEach((input) => {
                input.classList.remove('input-invalid');
            });

            Object.entries(values).forEach(([id, fallbackMessage]) => {
                const input = document.getElementById(id);
                const message = document.querySelector(`[data-for="${id}"]`);
                const isPassword = id === 'pass' || id === 'passRep';
                const empty = input.value.trim().length === 0;
                const tooShort = id === 'pass' && input.value.length < 6;

                if (empty || tooShort) {
                    valid = false;
                    input.classList.add('input-invalid');
                    if (message) message.textContent = fallbackMessage;
                } else if (!isPassword && id === 'username' && input.value.trim().length < 3) {
                    valid = false;
                    input.classList.add('input-invalid');
                    if (message) message.textContent = 'Korisničko ime mora imati barem 3 znaka.';
                }
            });

            const pass = document.getElementById('pass');
            const passRep = document.getElementById('passRep');
            if (pass.value !== passRep.value) {
                valid = false;
                pass.classList.add('input-invalid');
                passRep.classList.add('input-invalid');
                const message = document.querySelector('[data-for="passRep"]');
                if (message) message.textContent = 'Lozinke nisu iste.';
            }

            if (!valid) event.preventDefault();
        });
    }

    document.querySelectorAll('[data-confirm-delete]').forEach((button) => {
        button.addEventListener('click', (event) => {
            if (!window.confirm('Želiš li stvarno obrisati ovu vijest?')) {
                event.preventDefault();
            }
        });
    });
});
