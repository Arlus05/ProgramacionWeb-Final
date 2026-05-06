function validateCreditCardNumber(cardNumber) {
    cardNumber = cardNumber.replace(/\s+/g, '').replace(/-/g, '');
    
    if (!/^\d+$/.test(cardNumber) || cardNumber.length < 13 || cardNumber.length > 19) {
        return false;
    }
    
    let sum = 0;
    let shouldDouble = false;
    
    for (let i = cardNumber.length - 1; i >= 0; i--) {
        let digit = parseInt(cardNumber.charAt(i));
        
        if (shouldDouble) {
            digit *= 2;
            if (digit > 9) {
                digit -= 9;
            }
        }
        
        sum += digit;
        shouldDouble = !shouldDouble;
    }
    
    return (sum % 10) === 0;
}

function getCardType(cardNumber) {
    const visaRegEx = /^4[0-9]{12}(?:[0-9]{3})?$/;
    const mastercardRegEx = /^5[1-5][0-9]{14}$/;
    const amexRegEx = /^3[47][0-9]{13}$/;
    const dinersRegEx = /^3(?:0[0-5]|[68][0-9])[0-9]{11}$/;
    
    if (visaRegEx.test(cardNumber)) {
        return 'Visa';
    } else if (mastercardRegEx.test(cardNumber)) {
        return 'Mastercard';
    } else if (amexRegEx.test(cardNumber)) {
        return 'American Express';
    } else if (dinersRegEx.test(cardNumber)) {
        return 'Diners Club';
    } else {
        return 'Desconocido';
    }
}