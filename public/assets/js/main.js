const membershipType = document.getElementById('membership_type_id');
const amount = document.getElementById('amount');

if (membershipType && amount) {
    membershipType.addEventListener('change', () => {
        const price = membershipType.selectedOptions[0]?.dataset.price;
        if (price && !amount.value) {
            amount.value = Number(price).toFixed(2);
        }
    });
}
