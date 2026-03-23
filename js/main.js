// main.js — DriveEasy Rentals

// Auto-calculate and show total cost on the available cars page
document.addEventListener('DOMContentLoaded', function () {

    // For each car card with rent inputs, calculate total dynamically
    document.querySelectorAll('.rent-form').forEach(function (form) {
        const daysSelect  = form.querySelector('.select-days');
        const totalSpan   = form.querySelector('.total-cost');
        const rentPerDay  = parseFloat(form.dataset.rent || 0);

        function updateTotal() {
            const days = parseInt(daysSelect.value) || 0;
            const total = (days * rentPerDay).toFixed(2);
            if (totalSpan) {
                totalSpan.textContent = days > 0 ? '₹' + total : '--';
            }
        }

        if (daysSelect) {
            daysSelect.addEventListener('change', updateTotal);
            daysSelect.addEventListener('input', updateTotal);
            updateTotal(); // Initial call
        }

    });

    // Set minimum date to today for start date inputs
    const dateInputs = document.querySelectorAll('input[type="date"].start-date');
    const today = new Date().toISOString().split('T')[0];
    dateInputs.forEach(function (input) {
        input.min = today;
        if (!input.value) input.value = today;
    });
});
