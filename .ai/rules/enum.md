---
globs:
  - app/Services/**
  - app/Enums/**
---

# Enum

## Dove stanno gli enum
Un enum che serve a un algoritmo puro sta nella cartella di quel servizio (`app/Services/<Area>`). `app/Enums` è
riservata agli enum trasversali all'app (modelli, ruoli). Gli enum sono string-backed con valori in italiano.
