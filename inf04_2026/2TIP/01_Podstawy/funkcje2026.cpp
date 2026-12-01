#include <iostream>
#include <cmath>
using namespace std;

//Definicja funkcji
double poleProstokata(double a, double b) {
    return a * b;
}

//Deklaracja funkcji
double obwodProstokata(double, double);
double poleKwadratu(double);
void dzien();
int zwiekszOJeden(int);
void ustawZero(int&); //referencja

int main()
{
    double x;
    cout << "Podaj liczbe: ";
    cin >> x;
    cout << "Pierwiastek z x = " << sqrt(x) << endl;
    cout << "Kwadrat x = " << pow(x, 2) << endl;
    cout << "x do potegi 3 = " << pow(x, 3) << endl;

    //wywołanie funkcji
    cout << "Pole prostokata wynosi " << poleProstokata(5, 8) << endl;
    cout << "Pole kwadratu wynosi " << poleKwadratu(6) << endl;
    dzien();
    int liczba = 9;
    cout << zwiekszOJeden(liczba) << endl;
    cout << liczba << endl;

    int liczba2 = 8;
    ustawZero(liczba2);
    cout << liczba2 << endl;
}

double obwodProstokata(double a, double b) {
    return 2 * (a + b);
}

double poleKwadratu(double a) {
    //return a * a;
    return poleProstokata(a, a);
}

void dzien() {
    cout << "Ladny mamy dzien" << endl;
}

int zwiekszOJeden(int l) {
    return l + 1;
}

void ustawZero(int &l) {
    l = 0;
}