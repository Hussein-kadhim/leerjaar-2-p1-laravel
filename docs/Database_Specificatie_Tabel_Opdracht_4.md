# Database Specificatie Tabellen: BE-opdracht 04 - Overzicht Allergenen

**Database:** `laravel` / `Jamin`  
**Datum:** 27-11-2026  
**Auteur:** KadhimH  
**Klas:** IO-SD-2509AB  
**Opdracht:** BE-opdracht 04: Overzicht Allergenen  

---

### 1. Tabel: `Contact` (Adres)
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| Straat | VARCHAR | 100 | No | Straatnaam van het adres |
| Huisnummer | VARCHAR | 20 | No | Huisnummer inclusief toevoeging |
| Postcode | VARCHAR | 10 | No | Postcode (bijv. 1045CB) |
| Stad | VARCHAR | 100 | No | Vestigingsplaats / Stad |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

---

### 2. Tabel: `Leverancier`
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| Naam | VARCHAR | 100 | No | Bedrijfsnaam leverancier |
| ContactPersoon | VARCHAR | 100 | No | Naam van de contactpersoon |
| LeverancierNummer | VARCHAR | 20 | No | Uniek leveranciernummer (bijv. L1029384719) |
| Mobiel | VARCHAR | 20 | No | Mobiel nummer contactpersoon |
| ContactId | INT UNSIGNED | | Yes | Foreign Key -> Contact(Id). Mag NULL zijn bij leverancier zonder adres |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

*Opmerking:* In Opdracht 04 is leverancier 7 toegevoegd: `Hom Ken Food` met ContactId = NULL (geen adresgegevens bekend).

---

### 3. Tabel: `Product`
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| Naam | VARCHAR | 100 | No | Naam van het snoepgoed product |
| Barcode | VARCHAR | 20 | No | Barcode / EAN-13 code |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

*Opmerking:* In Opdracht 04 is product 14 toegevoegd: `Drop ninja’s` (Barcode: 8719587323277).

---

### 4. Tabel: `Allergeen`
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| Naam | VARCHAR | 100 | No | Naam van het allergeen (bijv. Lactose, Soja) |
| Omschrijving | VARCHAR | 255 | No | Waarschuwing / Omschrijving allergeen |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

---

### 5. Tabel: `Magazijn`
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| ProductId | INT UNSIGNED | | No | Foreign Key -> Product(Id) |
| VerpakkingsEenheid | DECIMAL | 4,1 | No | Gewicht per eenheid in kg |
| AantalAanwezig | SMALLINT UNSIGNED | | Yes | Huidige voorraad in magazijn (NULL indien geen voorraad) |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

---

### 6. Tabel: `ProductPerAllergeen` (Koppeltabel)
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| ProductId | INT UNSIGNED | | No | Foreign Key -> Product(Id) |
| AllergeenId | INT UNSIGNED | | No | Foreign Key -> Allergeen(Id) |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

*Opmerking:* In Opdracht 04 is koppeling 13 toegevoegd: `ProductId 14` (Drop ninja’s) met `AllergeenId 5` (Soja).

---

### 7. Tabel: `ProductPerLeverancier` (Koppeltabel)
| Kolom naam | Datatype | Lengte | Nullable | Opmerking |
| :--- | :--- | :--- | :--- | :--- |
| Id | INT UNSIGNED | | No | Primary Key (AUTO_INCREMENT) |
| LeverancierId | INT UNSIGNED | | No | Foreign Key -> Leverancier(Id) |
| ProductId | INT UNSIGNED | | No | Foreign Key -> Product(Id) |
| DatumLevering | DATE | | No | Datum van levering |
| Aantal | INT | | No | Aantal geleverde stuks |
| DatumEerstVolgendeLevering | DATE | | Yes | Geplande volgende leverdatum (NULL als onbekend) |
| IsActief | BIT | 1 | No | Systeemveld (Default 1) |
| Opmerking | VARCHAR | 250 | Yes | Systeemveld |
| DatumAangemaakt | DATETIME | 6 | No | Systeemveld (Current timestamp) |
| DatumGewijzigd | DATETIME | 6 | No | Systeemveld (On update timestamp) |

*Opmerking:* In Opdracht 04 is levering 18 toegevoegd: `LeverancierId 7` (Hom Ken Food) met `ProductId 14` (Drop ninja’s) met Aantal 20.
