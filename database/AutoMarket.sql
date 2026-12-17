-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Dic 17, 2026 alle 12:22
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `automarket`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `automobili`
--

CREATE TABLE `automobili` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `titolo` varchar(150) NOT NULL,
  `breve_descrizione` varchar(255) DEFAULT NULL,
  `descrizione` text DEFAULT NULL,
  `immatricolazione` year(4) DEFAULT NULL,
  `chilometri` int(11) DEFAULT NULL,
  `potenza` int(11) DEFAULT NULL,
  `modello` varchar(100) DEFAULT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `colore` varchar(30) DEFAULT NULL,
  `stato` varchar(20) NOT NULL DEFAULT 'disponibile',
  `prezzo` decimal(10,2) NOT NULL,
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp(),
  `utente_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `automobili`
--

INSERT INTO `automobili` (`id`, `foto`, `titolo`, `breve_descrizione`, `descrizione`, `immatricolazione`, `chilometri`, `potenza`, `modello`, `marca`, `colore`, `stato`, `prezzo`, `data_creazione`, `utente_id`) VALUES
(1, 'uploads/panda.jpg', 'Fiat Panda 1.2', 'Piccola e pratica, ideale per la città.', 'Fiat Panda in buone condizioni, con manutenzione regolare.', '2020', 45000, 70, 'Panda', 'Fiat', 'Bianco', 'disponibile', 8500.00, '2026-12-14 12:17:56', 1),
(2, 'uploads/golf.jpg', 'Volkswagen Golf 2.0 TDI', 'Auto spaziosa e dai consumi contenuti.', 'Volkswagen Golf diesel, ottima per viaggi.', '2019', 78000, 150, 'Golf', 'Volkswagen', 'Nero', 'disponibile', 17500.00, '2026-12-14 12:17:56', 2),
(3, 'uploads/500.jpg', 'Fiat 500 Hybrid', 'Compatta ed elegante.', 'Fiat 500 Hybrid con interni curati.', '2022', 25000, 70, '500', 'Fiat', 'Rosso', 'disponibile', 13500.00, '2026-12-14 12:17:56', 4),
(4, 'uploads/audi.jpg', 'Audi A3 Sportback', 'Berlina sportiva e confortevole.', 'Audi A3 con diversi optional.', '2021', 52000, 150, 'A3', 'Audi', 'Grigio', 'disponibile', 24500.00, '2026-12-14 12:17:56', 1),
(6, 'uploads/clio.jpg', 'Renault Clio', 'Utilitaria comoda e versatile.', 'Renault Clio in buono stato generale.', '2018', 95000, 90, 'Clio', 'Renault', 'Grigio', 'disponibile', 9200.00, '2026-12-14 12:17:56', 4);

-- --------------------------------------------------------

--
-- Struttura della tabella `preferiti`
--

CREATE TABLE `preferiti` (
  `utente_id` int(11) NOT NULL,
  `automobile_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `preferiti`
--

INSERT INTO `preferiti` (`utente_id`, `automobile_id`) VALUES
(1, 2),
(1, 3),
(2, 1),
(2, 4),
(4, 1),
(4, 2);

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ruolo` varchar(20) NOT NULL DEFAULT 'utente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id`, `nome`, `password`, `ruolo`) VALUES
(1, 'mario', 'mario', 'utente'),
(2, 'luca', 'luca', 'utente'),
(3, 'admin', 'admin', 'admin'),
(4, 'giulia', 'giulia', 'utente');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `automobili`
--
ALTER TABLE `automobili`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utente_id` (`utente_id`);

--
-- Indici per le tabelle `preferiti`
--
ALTER TABLE `preferiti`
  ADD PRIMARY KEY (`utente_id`,`automobile_id`),
  ADD KEY `automobile_id` (`automobile_id`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `automobili`
--
ALTER TABLE `automobili`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `automobili`
--
ALTER TABLE `automobili`
  ADD CONSTRAINT `automobili_ibfk_1` FOREIGN KEY (`utente_id`) REFERENCES `utenti` (`id`) ON DELETE CASCADE;

--
-- Limiti per la tabella `preferiti`
--
ALTER TABLE `preferiti`
  ADD CONSTRAINT `preferiti_ibfk_1` FOREIGN KEY (`utente_id`) REFERENCES `utenti` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `preferiti_ibfk_2` FOREIGN KEY (`automobile_id`) REFERENCES `automobili` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
