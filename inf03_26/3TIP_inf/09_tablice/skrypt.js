const oceny = [5, 3, 4, 6, 1, 3, 4];
const miasta = ["Kraków", "Gdańsk", "Niepołomice"];
const pusta = [];
const rozne = [17, "Ola", true];

console.log(oceny);
console.log(typeof oceny);
console.log(Array.isArray(oceny));

console.log(miasta[2]);

miasta.push("Wieliczka"); //dodaje element na końcu tablicy
console.log(miasta);
let n = miasta.length; //zwraca liczbę elementów tablicy

document.writeln(miasta[n-1] + "<br>"); //ostatni element tablicy

console.log(pusta.length); //pusta tablica ma 0 elementów

const imiona = ["Zosia", "Ala", "Wojtek", "Tomek"];
console.log(imiona[2]);
imiona[2] = "Darek"; //zamienia wartość
imiona[4] = "Tola"; //dodaje nowy element do listy
console.log(imiona);

const dniTygodnia = ["pon", "wt", "śr", "czw", "pt"];
let dzisiaj = 3;
console.log(dniTygodnia[dzisiaj+1]);

document.writeln(miasta); //wykonuje się metoda miasta.toString()
document.writeln("<p>Miasta w tablicy</p>")
document.writeln("<ul>");
for(let i = 0; i < miasta.length; i++){
    document.write(`<li>${miasta[i]}</li>`);
}
document.writeln("</ul>");