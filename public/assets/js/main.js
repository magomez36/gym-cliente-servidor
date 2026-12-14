const membershipType = document.getElementById('membership_type_id');
const amount = document.getElementById('amount');

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

if (membershipType && amount) {
    membershipType.addEventListener('change', () => {
        const price = membershipType.selectedOptions[0]?.dataset.price;
        if (price && !amount.value) {
            amount.value = Number(price).toFixed(2);
        }
    });
}

// Mostrar u ocultar la contraseña sin alterar el envío del formulario.
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (!input) {
        return;
    }
    button.hidden = false;
    button.addEventListener('click', () => {
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(visible));
        button.querySelector('[data-label]').textContent = visible ? 'Ocultar' : 'Mostrar';
    });
});
