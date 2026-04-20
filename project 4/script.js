function convertCurrency() {
    let amount = document.getElementById("amount").value;
    let currency = document.getElementById("currency").value;
    let rate = document.getElementById("rate").value;
    let resultBox = document.getElementById("result");

    if (amount === "" || rate === "") {
        resultBox.innerHTML = "Please enter amount and rate!";
        return;
    }

    let result = amount / rate;

    resultBox.innerHTML = amount + " FRW = " + result + " " + currency;
}