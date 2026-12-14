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
