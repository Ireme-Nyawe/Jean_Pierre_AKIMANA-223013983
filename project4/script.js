const form = document.getElementById('converter-form');
const amountInput = document.getElementById('amount');
const currencySelect = document.getElementById('currency');
const rateInput = document.getElementById('rate');
const resultBox = document.getElementById('result-box');

form.addEventListener('submit', function (event) {
    event.preventDefault();

    const amount = parseFloat(amountInput.value);
    const rate = parseFloat(rateInput.value);
    const currency = currencySelect.value;

    if (Number.isNaN(amount) || amount < 0) {
        resultBox.textContent = 'Please enter a valid FRW amount.';
        return;
    }

    if (Number.isNaN(rate) || rate <= 0) {
        resultBox.textContent = 'Please enter a valid conversion rate.';
        return;
    }

    const converted = amount * rate;
    const formatted = converted.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    resultBox.textContent = `Converted amount: ${formatted} ${currency}`;
});
