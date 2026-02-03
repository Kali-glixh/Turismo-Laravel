document.addEventListener('DOMContentLoaded', function () {

    const form =
        document.getElementById('reservation-form') ||
        document.getElementById('reservation-edit-form');

    if (!form) return;

    const pricePerDay = parseFloat(form.dataset.price);
    if (isNaN(pricePerDay)) return;

    const startDate  = document.getElementById('start_date');
    const endDate    = document.getElementById('end_date');
    const people     = document.getElementById('people');
    const totalPrice = document.getElementById('total-price');

    if (!startDate || !endDate || !people || !totalPrice) return;

    function calculateTotal() {
        if (!startDate.value || !endDate.value) {
            totalPrice.textContent = '0.00';
            return;
        }

        const start = new Date(startDate.value);
        const end   = new Date(endDate.value);

        if (end < start) {
            totalPrice.textContent = '0.00';
            return;
        }

        const days = ((end - start) / (1000 * 60 * 60 * 24)) + 1;
        const total = days * pricePerDay * parseInt(people.value);

        totalPrice.textContent = total.toFixed(2);
    }

    startDate.addEventListener('change', calculateTotal);
    endDate.addEventListener('change', calculateTotal);
    people.addEventListener('input', calculateTotal);

    calculateTotal();
});
