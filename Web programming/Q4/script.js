document.getElementById('convertBtn').addEventListener('click', function() {
    // 1. Get values from the inputs
    const amount = document.getElementById('amount').value;
    const rate = document.getElementById('rate').value;
    const currency = document.getElementById('currency').value;
    const resultBox = document.getElementById('resultBox');

    // 2. Check if the user entered numbers
    if (amount === "" || rate === "") {
        resultBox.innerText = "Please enter both amount and rate.";
        return;
    }

    // 3. Perform the calculation
    const converted = (parseFloat(amount) /  parseFloat(rate)).toFixed(2);

    // 4. Display the result
    resultBox.innerHTML = `Result: ${converted} ${currency}`;
});