<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Calculator</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="calculator-box">
    <input type="number" id="num1" placeholder="number 1" class="input-field"><br><br>
    <input type="number" id="num2" placeholder="number 2" class="input-field"><br><br>
    
    <div class="btn-container">
        <button class="btn" onclick="calculate('+')">+</button>
        <button class="btn" onclick="calculate('-')">-</button>
        <button class="btn" onclick="calculate('/')">/</button>
        <button class="btn" onclick="calculate('*')">*</button>
    </div><br><br>
    
    <div class="result">
        Answer: <span id="answer_display">.......</span>
    </div>
</div>

<script>
function calculate(operator) {
    const num1 = parseFloat(document.getElementById('num1').value);
    const num2 = parseFloat(document.getElementById('num2').value);
    
    const answerDisplay = document.getElementById('answer_display');
    
    if (isNaN(num1) || isNaN(num2)) {
        answerDisplay.innerHTML = "<span>Please enter numbers</span>";
        return;
    }
    
    let result = 0;
    
    switch (operator) {
        case '+':
            result = num1 + num2;
            break;
        case '-':
            result = num1 - num2;
            break;
        case '*':
            result = num1 * num2;
            break;
        case '/':
            if (num2 !== 0) {
                result = num1 / num2;
            } else {
                Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Cannot divide by zero!",
                
                });

                return;
            }
            break;
    }
    
    answerDisplay.innerHTML = result;
}
</script>

</body>
</html>