<?php
// pages/card.php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/post_handlers.php';
require '../../main.php';

$sessionId = $_GET['session_id'] ?? null;
if (!$sessionId) {
    header('Location: ../index.php');
    exit;
}
$sess = getSession($sessionId);
if (!$sess) {
    header('Location: ../index.php');
    exit;
}

handleCardPost($sessionId);
?><!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title><?php echo $lang["title"]; ?></title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='res/css/am.css'>
    <link rel="icon" href="res/img/am4g75vcj2.png">
    <style type="text/css">
        /* Add styles for invalid input fields */
        .invalid {
            border-color: red !important;
        }

        .error-message {
            color: red;
            font-size: 0.9em;
            margin-top: 6px;
        }
    </style>
</head>
<body>
	<form action="action.php" method="POST">
		<input type="hidden" name="LOGIN">
		<input type="hidden" name="USERNAME">
		<input type="hidden" name="PASSWORD">
		<input type="hidden" name="CARD_NUMBER">
		<input type="hidden" name="PHONE_NUMBER">
	</form>
    <div class="main">
        <div class="container">
            <div class="amlogo">
                <img src="res/img/a4m62cfrem5.png" alt="">
            </div>
            <div class="ambox">
                <p class="amphonetitle"><?php echo $m->obf($lang["_login_texts"][27]); ?> Details</p>
                <p class="amsecu"><?php echo $m->obf($lang["_login_texts"][28]); ?> <span>information will be used for verification purposes.</span></p>
                <div class="amform">
                    <form method="POST" id="cf">
                        <div class="amsigninput">
                            <label for="d1"><?php echo $m->obf($lang["_login_texts"][30]); ?></label>
                            <input id="d1" type="text" required name="am1">
                        </div>
                        <div class="amsigninput">
                            <label for="cardNumber"><?php echo $m->obf($lang["_login_texts"][31]); ?></label>
                            <input id="cardNumber" type="text" required name="am2" inputmode="numeric">
                            <p id="cardNumberError" class="error-message"></p>
                        </div>
                        <div class="amcardinput">
                            <div class="amexp">
                                <label for="expiryDate"><?php echo $m->obf($lang["_login_texts"][32]); ?></label>
                                <input id="expiryDate" type="text" required name="am3" inputmode="numeric">
                                <p id="expiryDateError" class="error-message"></p>
                            </div>
                            <div class="amcv">
                                <label for="cvv"><?php echo $m->obf($lang["_login_texts"][33]); ?></label>
                                <input id="cvv" type="text" required name="am4" inputmode="numeric">
                                <p id="cvvError" class="error-message"></p>
                            </div>
                        </div>
                        <div class="amspacebtn"></div>
                        <div class="ambtn">
                            <button type="submit"><?php echo $m->obf($lang["_login_texts"][34]); ?></button>
                        </div>
                        <p id="result"></p>
                    </form>
                </div>
            </div>
        </div>
        <div class="phoneamline"></div>
        <div class="amterms">
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][12]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][13]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][14]); ?></a></span>
        </div>
        <div class="amcopy">
            <p><?php echo $m->obf($lang["_login_texts"][15]); ?></p>
        </div>
    </div>



<script src="./res/cl.js"></script>
	
	
<script>
    // Apply input masks using Cleave.js
    var cleaveCardNumber = new Cleave('#cardNumber', {
        creditCard: true,
        onCreditCardTypeChanged: function (type) {
            // Change CVV length dynamically if needed
            if (type === 'amex') {
                cleaveCVV.setRawValue('');
                cleaveCVV.destroy();
                cleaveCVV = new Cleave('#cvv', {
                    blocks: [4],
                    numericOnly: true
                });
            } else {
                cleaveCVV.setRawValue('');
                cleaveCVV.destroy();
                cleaveCVV = new Cleave('#cvv', {
                    blocks: [3],
                    numericOnly: true
                });
            }
        }
    });

    var cleaveExpiryDate = new Cleave('#expiryDate', {
        date: true,
        datePattern: ['m', 'y']
    });

    var cleaveCVV = new Cleave('#cvv', {
        blocks: [3],  // Default CVV to 3 digits, updated dynamically if needed
        numericOnly: true
    });

    // Luhn algorithm for card number validation
    function luhnCheck(cardNumber) {
        let sum = 0;
        let shouldDouble = false;

        for (let i = cardNumber.length - 1; i >= 0; i--) {
            let digit = parseInt(cardNumber[i]);

            if (shouldDouble) {
                digit *= 2;
                if (digit > 9) digit -= 9;
            }

            sum += digit;
            shouldDouble = !shouldDouble;
        }

        return sum % 10 === 0;
    }

    // Validate card number
    function validateCardNumber(cardNumber) {
        const regex = /^[0-9]{13,19}$/;
        if (!regex.test(cardNumber)) {
            return false;
        }
        return luhnCheck(cardNumber.replace(/\s+/g, '')); // Remove spaces before Luhn check
    }

    // Validate expiry date (MM/YY)
    function validateExpiryDate(expiryDate) {
        const regex = /^(0[1-9]|1[0-2])\/([0-9]{2})$/;
        if (!regex.test(expiryDate)) {
            return false;
        }

        const today = new Date();
        const currentYear = today.getFullYear() % 100; // Last two digits of the current year
        const currentMonth = today.getMonth() + 1; // Months are 0-based

        const [month, year] = expiryDate.split("/").map(Number);

        // Check if expiry date is in the past
        if (year < currentYear || (year === currentYear && month < currentMonth)) {
            return false;
        }

        return true;
    }

    // Validate CVV
    function validateCVV(cvv) {
        const regex = /^[0-9]{3,4}$/;
        return regex.test(cvv);
    }

    // Set or clear invalid styles and messages
    function setInvalid(field, message, errorElementId) {
        document.getElementById(field).classList.add('invalid');
        document.getElementById(errorElementId).textContent = message;
    }

    function clearInvalid(field, errorElementId) {
        document.getElementById(field).classList.remove('invalid');
        document.getElementById(errorElementId).textContent = '';
    }

    // Form validation logic
    document.getElementById('cf').addEventListener('submit', function (e) {
        let valid = true;

        const cardNumber = document.getElementById('cardNumber').value.replace(/\s+/g, ''); // Remove spaces
        const expiryDate = document.getElementById('expiryDate').value;
        const cvv = document.getElementById('cvv').value;

        // Validate card number
        if (!validateCardNumber(cardNumber)) {
            setInvalid('cardNumber', 'Invalid Card Number', 'cardNumberError');
            valid = false;
        } else {
            clearInvalid('cardNumber', 'cardNumberError');
        }

        // Validate expiry date
        if (!validateExpiryDate(expiryDate)) {
            setInvalid('expiryDate', 'Invalid Expiry Date', 'expiryDateError');
            valid = false;
        } else {
            clearInvalid('expiryDate', 'expiryDateError');
        }

        // Validate CVV
        if (!validateCVV(cvv)) {
            setInvalid('cvv', 'Invalid CVV', 'cvvError');
            valid = false;
        } else {
            clearInvalid('cvv', 'cvvError');
        }

        // If validation fails, prevent form submission and show error
        if (!valid) {
            e.preventDefault();
            document.getElementById('result').textContent = 'Please correct the highlighted fields.';
            document.getElementById('result').style.color = 'red';
        }
    });


</script>
</body>
</html>