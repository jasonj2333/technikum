//wyrażenie funkcyjne
const suma = function(a, b){
    return a + b;
}

console.log(suma(5, 8));

function zastosuj(a, b, operacja){
    return operacja(a, b);
}

console.log(zastosuj(16, 7, suma));

console.log(zastosuj(78, 9, function(a, b){
    return a-b;
}));
//funkcja strzalkowa
const pomnoz = (a, b) => a * b;
console.log(pomnoz(4, 7));
console.log(zastosuj(3, 17, pomnoz));
console.log(zastosuj(5, 12, (a, b) => a / b));