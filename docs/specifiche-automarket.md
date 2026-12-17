# Specifiche di Progetto — AutoMarket

## 1. Descrizione generale
Sistema di catalogazione e compravendita di automobili usate/di seconda mano denominato **AutoMarket**.

## 2. Ruoli e modalità di accesso
* **Utente non loggato (accesso anonimo):** può consultare il catalogo delle automobili disponibili, usare i filtri e aprire il pop-up di dettaglio di una scheda auto, senza poter pubblicare annunci o salvare preferiti.
* **Utente loggato:** riconosciuto tramite credenziali di accesso (verificare coerenza tra campo di identificazione/login — es. `nome` o `username` — e `password`). Può:
  * visualizzare il catalogo delle automobili disponibili in seconda mano;
  * aggiungere nuove automobili in vendita di seconda mano;
  * aggiungere o rimuovere automobili dai propri preferiti.
* **Amministratore di sistema:** può modificare o eliminare gli articoli/annunci presenti nel sistema.

## 3. Funzionalità principali
* **Pubblicazione automobile:** per ogni macchina pubblicata l'utente inserisce:
  * foto
  * titolo
  * breve descrizione
  * descrizione più lunga
  * immatricolazione
  * chilometri
  * potenza
  * marca
  * modello
  * colore
  * prezzo
* **Dettaglio tramite pop-up:** cliccando sulla card di un'automobile si apre un pop-up con le informazioni della vettura.
* **Filtri catalogo:** possibilità di filtrare le automobili per:
  * marca
  * colore
  * chilometri percorsi

## 4. Modello dati (Entità e attributi)

### Entità
* **automobili:** `id`, `foto`, `titolo`, `breve descrizione`, `descrizione più lunga`, `immatricolazione`, `chilometri`, `potenza`, `marca`, `modello`, `colore`, `stato`, `prezzo`, `utente_id` (FK)
* **utenti:** `id`, `nome`, `password`, `ruolo` *(aggiungere eventuale `username`/identificativo univoco se diverso da `nome`)*
* **preferiti:** `utente_id` (PFK), `automobile_id` (PFK)

### Tipi di dato
#### Automobili
* `id`: `int`
* `foto`: `varchar(255)`
* `titolo`: `varchar(150)`
* `breve descrizione`: `varchar(255)`
* `descrizione più lunga`: `text`
* `immatricolazione`: `year`
* `chilometri`: `int`
* `potenza`: `int`
* `modello`: `varchar(100)`
* `marca`: `varchar(50)`
* `colore`: `varchar(30)`
* `stato`: `varchar(20)`
* `prezzo`: `decimal(10,2)`
* `utente_id`: `int`

#### Utenti
* `id`: `int`
* `nome`: `varchar(100)`
* `password`: `varchar(255)`
* `ruolo`: `varchar(20)`

#### Preferiti
* `utente_id`: `int`
* `automobile_id`: `int`

## 5. Allegati in `docs/`
* Schema E/R del database
* PDF con le schede/schermate esportate da Figma