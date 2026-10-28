---
globs:
  - app/Models/**
---

# Modelli

## Nome della tabella esplicito
I modelli hanno nomi italiani: dichiara sempre `protected $table` con il plurale italiano (`tornei`, `coppie`).

## Valori derivati come metodi, non accessor
Valori calcolati ed etichette del modello sono metodi pubblici con un nome (`etichettaX()`, `haX()`), non accessor.
Si chiamano come metodi, anche nelle view.
