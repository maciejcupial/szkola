# Pizzeria: mini projekt z klasą i formularzem

Mały projekt na trzy lekcje. Najpierw budujesz klasę `PizzaOrder`, która opisuje jedno zamówienie,
potem chowasz jej dane przez `private`, a na końcu formularz w HTML wysyła zamówienie do PHP,
które robi z niego obiekt i liczy cenę. Wygląd obu stron daje wspólny plik `style.css`.

Komentarze w kodzie są po angielsku i tylko tam, gdzie coś może być niejasne.

## Jak uruchomić

1. Uruchom XAMPP Control Panel i wciśnij **Start** przy module **Apache**.
2. Skopiuj cały folder do `htdocs\nazwisko`, tak żeby nazywał się `pizzeria`:
   - Windows: `C:\xampp\htdocs\nazwisko\pizzeria`
   - Mac: `/Applications/XAMPP/htdocs/nazwisko/pizzeria`
3. Kroki 1 i 2: otwórz `http://localhost/nazwisko/pizzeria/order.php`.
4. Krok 3: otwórz `http://localhost/nazwisko/pizzeria/order.html`, wypełnij formularz i kliknij
   „Zamawiam”.
5. Bez XAMPP: w terminalu, stojąc w folderze `pizzeria`, wpisz `php -S localhost:8000`
   i otwórz `http://localhost:8000/order.php`.

## Co jest w plikach

- `order.php`: klasa `PizzaOrder`, dwa zamówienia zrobione przez `new` i strona, która je wypisuje.
- `order.html`: formularz zamówienia z polami „Imię” i „Pizza”, potrzebny w kroku 3.
- `style.css`: kolory i wygląd obu stron.

## Co zmienić

Szukaj komentarzy `TU ZMIEŃ`. Po każdym kroku zrób commit w GitHub Desktop.

**Krok 1, konstruktor.** W `__construct()` zapisz cztery parametry we właściwościach przez `$this->`.
Metoda `getSummary()` ma zwrócić tekst w stylu „Margherita, średnia, sztuk: 2”. Polską nazwę
rozmiaru weź z tablicy `$this->sizeNames`. Ma się pojawić:

```
Ola
Margherita, średnia, sztuk: 2
Kuba
Hawajska, duża, sztuk: 1
```

**Krok 2, private.** Zmień `$size`, `$quantity` i `$sizeNames` na `private`. Dopisz prywatną tablicę
cen `$prices = ["small" => 25, "medium" => 32, "large" => 39]` i metodę `getTotal()`, która zwraca
cenę rozmiaru razy liczbę sztuk. Pod każdym zamówieniem wypisz `<p class="total">Do zapłaty: ... zł</p>`.
Ma się pojawić „Do zapłaty: 64 zł” u Oli i „Do zapłaty: 39 zł” u Kuby.

**Krok 3, formularz.** W `order.html` dopisz pole „Rozmiar” (`<select name="size">` z wartościami
`small`, `medium`, `large`) i pole „Liczba sztuk” (`<input type="number" name="quantity">`).
W `order.php` zamiast dwóch zamówień zrób jedno z danych z formularza:

```php
$order = new PizzaOrder($_POST["customerName"], $_POST["pizza"], $_POST["size"], $_POST["quantity"]);
```

Niżej wypisz jedną kartę: „Dziękujemy, Ola!”, podsumowanie i cenę, a pod kartą link
`<a class="button" href="order.html">Nowe zamówienie</a>`. Na koniec zmień kolory w `style.css`
i nazwę pizzerii na obu stronach.

## Częste błędy

- **Zamiast strony widzisz kod PHP.** Plik został otwarty podwójnym kliknięciem. PHP działa tylko
  przez `http://localhost`, z włączonym Apache.
- **Puste karty po kroku 1.** W konstruktorze brakuje `$this->` przed nazwą właściwości, więc wartość
  trafiła do zwykłej zmiennej, która znika po wyjściu z metody.
- **`Fatal error: Cannot access private property`.** W HTML zostało `$order1->size` albo
  `$order1->quantity`. Po kroku 2 te dane czytasz tylko przez metody `getSummary()` i `getTotal()`.
- **`Warning: Undefined array key "size"`.** W formularzu brakuje `name="size"` albo napis różni się
  od klucza w `$_POST`. Ten sam błąd zobaczysz, gdy po kroku 3 otworzysz `order.php` bez formularza:
  zaczynaj od `order.html`.
- **Strona bez kolorów.** `style.css` musi leżeć w tym samym folderze co obie strony.
