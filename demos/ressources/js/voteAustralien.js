document.addEventListener('DOMContentLoaded', function () {
    const selects = document.querySelectorAll('.vote-select');

    function updateOptions() {
        const selectedValues = new Set();
        selects.forEach(select => {
            if (select.value) {
                selectedValues.add(select.value);
            }
        });

        selects.forEach(select => {
            const currentVal = select.value;
            const options = select.querySelectorAll('option');

            options.forEach(option => {
                const optVal = option.value;
                if (!optVal) return;

                if (selectedValues.has(optVal) && optVal !== currentVal) {
                    option.style.display = 'none';
                } else {
                    option.style.display = '';
                }
            });
        });
    }

    selects.forEach(select => {
        select.addEventListener('change', updateOptions);
    });

    updateOptions();
});
