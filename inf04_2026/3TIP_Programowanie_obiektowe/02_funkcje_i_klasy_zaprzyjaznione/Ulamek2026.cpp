#include <iostream>
using namespace std;

class Ulamek {
    int licznik, mianownik;
    void skroc();
public:
    Ulamek();
    Ulamek(int licznik, int mianownik);
    Ulamek dodaj(const Ulamek&);
    void wypisz();

    friend Ulamek operator+(const Ulamek& u1, const Ulamek& u2);
    friend ostream& operator<<(ostream& os, Ulamek& u1);
    friend istream& operator>>(istream& is, Ulamek& u1);
};

int nwd(int a, int b) {
    return b == 0 ? a : nwd(b, a % b);
}

int main()
{
    Ulamek u1;
    Ulamek u2(3, 4);
    Ulamek u3(1, 6);
    u1.wypisz();
    u2.wypisz();

    cout << u1 << u2;
    //Ulamek wynik = u2.dodaj(u3);
    Ulamek wynik = u2 + u3;
    cout << endl;
    cout << wynik << endl;

    Ulamek u4;
    cin >> u4;
    cout << endl << u4;
}


Ulamek::Ulamek() {
    licznik = 1;
    mianownik = 1;
}

Ulamek::Ulamek(int licznik, int mianownik) : licznik(licznik), mianownik(mianownik) {
    int nwdLM = nwd(licznik, mianownik);
}

void Ulamek::skroc() {
    int nwdLM = nwd(licznik, mianownik);
    licznik = licznik / nwdLM;
    mianownik = mianownik / nwdLM;
}

void Ulamek::wypisz() {
    this->skroc();
    cout << licznik << "/" << mianownik << " ";
}

Ulamek Ulamek::dodaj(const Ulamek& u2) {
    Ulamek u;
    u.licznik = licznik * u2.mianownik + u2.licznik * mianownik;
    u.mianownik = mianownik * u2.mianownik;
    return u;
}

istream& operator>>(istream& is, Ulamek& u1) {
    cout << "Zdefiniuj ulamek:" << endl;
    cout << "Podaj licznik: ";
    is >> u1.licznik;
    cout << "Podaj mianownik: ";
    is >> u1.mianownik;
    return is;
}

Ulamek operator+(const Ulamek& u1, const Ulamek& u2) {
    Ulamek u;
    u.licznik = u1.licznik * u2.mianownik + u2.licznik * u1.mianownik;
    u.mianownik = u1.mianownik * u2.mianownik;
    return u;
}

ostream& operator<<(ostream& os, Ulamek& u1) {
    int nwdLM = nwd(u1.licznik, u1.mianownik);
    os << u1.licznik/nwdLM << "/" << u1.mianownik/nwdLM << " ";
    return os;
}
