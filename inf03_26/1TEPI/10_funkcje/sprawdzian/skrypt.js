function poleProstokata(a, b){
    return a*b;
}

console.log( poleProstokata(5, 8) );
console.log( poleProstokata(3, 7) );

function analizujWynik(punkty, maksPunktow){
    if(punkty < 0 || punkty > maksPunktow){
        return "Nieprawidłowe dane!";
    }
    if(maksPunktow <= 0){
        return "Nieprawidłowe dane!";
    }
    
    let procent = punkty/maksPunktow * 100;
    let ocena;

    if(procent <= 39) ocena = 1;
    else if(procent <= 54) ocena = 2;
    else if(procent <= 69) ocena = 3;
    else if(procent <= 84) ocena = 4;
    else if(procent <= 94) ocena = 5;
    else if(procent <= 100) ocena = 6;

    return `Wynik: ${procent}%, ocena: ${ocena}`;
}

let wynik = analizujWynik(15,20);
console.log( wynik );
document.writeln(wynik);