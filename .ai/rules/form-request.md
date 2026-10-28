---
globs:
  - app/Http/Requests/**
---

# Form Request

## Input già nella forma del dominio
Se l'input va normalizzato o trasformato, il Form Request espone un metodo pubblico con un nome che restituisce il
dato pronto (array tipizzato o DTO). Il controller chiama quello, non rielabora `validated()`.

## `authorize()` ricontrolla il ruolo
I Form Request delle rotte di amministrazione rifanno il controllo in `authorize()`, con
`$this->user()?->eAmministratore() ?? false`, anche se la rotta ha già `ruolo:amministratore`.
