-- ==============================================================================
-- DATABASE CREATE SCRIPT: BE-Opdracht 04 - Overzicht Allergenen
-- Auteur: KadhimH
-- Datum: 27-11-2026
-- Database: Jamin / laravel
-- ==============================================================================

DROP DATABASE IF EXISTS Jamin;
CREATE DATABASE Jamin;
USE Jamin;

-- ==============================================================================
-- DEEL 1: STAMTABELLEN (Zonder Foreign Keys)
-- ==============================================================================

-- Tabel 1: Contact
DROP TABLE IF EXISTS Contact;
CREATE TABLE Contact
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,Straat              VARCHAR(100) NOT NULL
    ,Huisnummer          VARCHAR(20) NOT NULL
    ,Postcode            VARCHAR(10) NOT NULL
    ,Stad                VARCHAR(100) NOT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- Tabel 2: Product
DROP TABLE IF EXISTS Product;
CREATE TABLE Product 
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,Naam                VARCHAR(100) NOT NULL
    ,Barcode             VARCHAR(20) NOT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- Tabel 3: Allergeen
DROP TABLE IF EXISTS Allergeen;
CREATE TABLE Allergeen 
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,Naam                VARCHAR(100) NOT NULL
    ,Omschrijving        VARCHAR(255) NOT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
);

-- ==============================================================================
-- DEEL 2: TABELLEN MET RELATIES (Foreign Keys)
-- ==============================================================================

-- Tabel 4: Leverancier (Heeft FK naar Contact)
DROP TABLE IF EXISTS Leverancier;
CREATE TABLE Leverancier 
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,Naam                VARCHAR(100) NOT NULL
    ,ContactPersoon      VARCHAR(100) NOT NULL
    ,LeverancierNummer   VARCHAR(20) NOT NULL
    ,Mobiel              VARCHAR(20) NOT NULL
    ,ContactId           INT UNSIGNED NULL DEFAULT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,CONSTRAINT FK_Leverancier_ContactId FOREIGN KEY (ContactId) REFERENCES Contact(Id) ON DELETE SET NULL ON UPDATE CASCADE
);

-- Tabel 5: Magazijn (Heeft FK naar Product)
DROP TABLE IF EXISTS Magazijn;
CREATE TABLE Magazijn 
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,ProductId           INT UNSIGNED NOT NULL
    ,VerpakkingsEenheid  DECIMAL(4,1) NOT NULL
    ,AantalAanwezig      SMALLINT UNSIGNED NULL DEFAULT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,CONSTRAINT FK_Magazijn_ProductId FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Tabel 6: ProductPerAllergeen (Koppeltabel Product en Allergeen)
DROP TABLE IF EXISTS ProductPerAllergeen;
CREATE TABLE ProductPerAllergeen 
(
     Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,ProductId           INT UNSIGNED NOT NULL
    ,AllergeenId         INT UNSIGNED NOT NULL
    ,IsActief            BIT NOT NULL DEFAULT 1
    ,Opmerking           VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt     DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd      DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,CONSTRAINT FK_ProductPerAllergeen_ProductId FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE ON UPDATE CASCADE
    ,CONSTRAINT FK_ProductPerAllergeen_AllergeenId FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Tabel 7: ProductPerLeverancier (Koppeltabel Product en Leverancier)
DROP TABLE IF EXISTS ProductPerLeverancier;
CREATE TABLE ProductPerLeverancier 
(
     Id                          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
    ,LeverancierId               INT UNSIGNED NOT NULL
    ,ProductId                   INT UNSIGNED NOT NULL
    ,DatumLevering               DATE NOT NULL
    ,Aantal                      INT NOT NULL
    ,DatumEerstVolgendeLevering  DATE NULL DEFAULT NULL
    ,IsActief                    BIT NOT NULL DEFAULT 1
    ,Opmerking                   VARCHAR(250) NULL DEFAULT NULL
    ,DatumAangemaakt             DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
    ,DatumGewijzigd              DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
    ,CONSTRAINT FK_ProductPerLeverancier_LeverancierId FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id) ON DELETE CASCADE ON UPDATE CASCADE
    ,CONSTRAINT FK_ProductPerLeverancier_ProductId FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ==============================================================================
-- DEEL 3: TESTDATA INVOEREN (7 Tabellen)
-- ==============================================================================

-- 1. Contact
INSERT INTO Contact (Id, Straat, Huisnummer, Postcode, Stad, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek', 1, NULL, NOW(6), NOW(6))
,(2, 'Den Dolderpad', '2', '1067RC', 'Utrecht', 1, NULL, NOW(6), NOW(6))
,(3, 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen', 1, NULL, NOW(6), NOW(6))
,(4, 'Bertrand Russellhof', '21', '2034AP', 'Den Haag', 1, NULL, NOW(6), NOW(6))
,(5, 'Leon van Bonstraat', '213', '145XC', 'Lunteren', 1, NULL, NOW(6), NOW(6))
,(6, 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras', 1, NULL, NOW(6), NOW(6));

-- 2. Leverancier (inclusief record 7 Hom Ken Food met ContactId = NULL)
INSERT INTO Leverancier (Id, Naam, ContactPersoon, LeverancierNummer, Mobiel, ContactId, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 'Venco', 'Bert van Linge', 'L1029384719', '06-28493827', 1, 1, NULL, NOW(6), NOW(6))
,(2, 'Astra Sweets', 'Jasper del Monte', 'L1029284315', '06-39398734', 2, 1, NULL, NOW(6), NOW(6))
,(3, 'Haribo', 'Sven Stalman', 'L1029324748', '06-24383291', 3, 1, NULL, NOW(6), NOW(6))
,(4, 'Basset', 'Joyce Stelterberg', 'L1023845773', '06-48293823', 4, 1, NULL, NOW(6), NOW(6))
,(5, 'De Bron', 'Remco Veenstra', 'L1023857736', '06-34291234', 5, 1, NULL, NOW(6), NOW(6))
,(6, 'Quality Street', 'Johan Nooij', 'L1029234586', '06-23458456', 6, 1, NULL, NOW(6), NOW(6))
,(7, 'Hom Ken Food', 'Hom Ken', 'L1029234599', '06-23458477', NULL, 1, NULL, NOW(6), NOW(6));

-- 3. Product (inclusief record 14 Drop ninja’s)
INSERT INTO Product (Id, Naam, Barcode, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 'Mintnopjes', '8719587231278', 1, NULL, NOW(6), NOW(6))
,(2, 'Schoolkrijt', '8719587326713', 1, NULL, NOW(6), NOW(6))
,(3, 'Honingdrop', '8719587327836', 1, NULL, NOW(6), NOW(6))
,(4, 'Zure Beren', '8719587321441', 1, NULL, NOW(6), NOW(6))
,(5, 'Cola Flesjes', '8719587321237', 1, NULL, NOW(6), NOW(6))
,(6, 'Turtles', '8719587322245', 1, NULL, NOW(6), NOW(6))
,(7, 'Witte Muizen', '8719587328256', 1, NULL, NOW(6), NOW(6))
,(8, 'Reuzen Slangen', '8719587325641', 1, NULL, NOW(6), NOW(6))
,(9, 'Zoute Rijen', '8719587322739', 1, NULL, NOW(6), NOW(6))
,(10, 'Winegums', '8719587327527', 0, NULL, NOW(6), NOW(6))
,(11, 'Drop Munten', '8719587322345', 1, NULL, NOW(6), NOW(6))
,(12, 'Kruis Drop', '8719587322265', 1, NULL, NOW(6), NOW(6))
,(13, 'Zoute Ruitjes', '8719587323256', 1, NULL, NOW(6), NOW(6))
,(14, 'Drop ninja’s', '8719587323277', 1, NULL, NOW(6), NOW(6));

-- 4. Allergeen (5 records)
INSERT INTO Allergeen (Id, Naam, Omschrijving, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 'Gluten', 'Dit product bevat gluten', 1, NULL, NOW(6), NOW(6))
,(2, 'Gelatine', 'Dit product bevat gelatine', 1, NULL, NOW(6), NOW(6))
,(3, 'AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen', 1, NULL, NOW(6), NOW(6))
,(4, 'Lactose', 'Dit product bevat lactose', 1, NULL, NOW(6), NOW(6))
,(5, 'Soja', 'Dit product bevat soja', 1, NULL, NOW(6), NOW(6));

-- 5. Magazijn (13 records)
INSERT INTO Magazijn (Id, ProductId, VerpakkingsEenheid, AantalAanwezig, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 1, 5.0, 453, 1, NULL, NOW(6), NOW(6))
,(2, 2, 2.5, 400, 1, NULL, NOW(6), NOW(6))
,(3, 3, 5.0, 1, 1, NULL, NOW(6), NOW(6))
,(4, 4, 1.0, 800, 1, NULL, NOW(6), NOW(6))
,(5, 5, 3.0, 234, 1, NULL, NOW(6), NOW(6))
,(6, 6, 2.0, 345, 1, NULL, NOW(6), NOW(6))
,(7, 7, 1.0, 795, 1, NULL, NOW(6), NOW(6))
,(8, 8, 10.0, 233, 1, NULL, NOW(6), NOW(6))
,(9, 9, 2.5, 123, 1, NULL, NOW(6), NOW(6))
,(10, 10, 3.0, NULL, 1, NULL, NOW(6), NOW(6))
,(11, 11, 2.0, 367, 1, NULL, NOW(6), NOW(6))
,(12, 12, 1.0, 467, 1, NULL, NOW(6), NOW(6))
,(13, 13, 5.0, 20, 1, NULL, NOW(6), NOW(6));

-- 6. ProductPerAllergeen (inclusief record 13: Product 14 met Allergeen 5 Soja)
INSERT INTO ProductPerAllergeen (Id, ProductId, AllergeenId, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 1, 2, 1, NULL, NOW(6), NOW(6))
,(2, 1, 1, 1, NULL, NOW(6), NOW(6))
,(3, 1, 3, 1, NULL, NOW(6), NOW(6))
,(4, 3, 4, 1, NULL, NOW(6), NOW(6))
,(5, 6, 5, 1, NULL, NOW(6), NOW(6))
,(6, 9, 2, 1, NULL, NOW(6), NOW(6))
,(7, 9, 5, 1, NULL, NOW(6), NOW(6))
,(8, 10, 2, 1, NULL, NOW(6), NOW(6))
,(9, 12, 4, 1, NULL, NOW(6), NOW(6))
,(10, 13, 1, 1, NULL, NOW(6), NOW(6))
,(11, 13, 4, 1, NULL, NOW(6), NOW(6))
,(12, 13, 5, 1, NULL, NOW(6), NOW(6))
,(13, 14, 5, 1, NULL, NOW(6), NOW(6));

-- 7. ProductPerLeverancier (inclusief record 18: Leverancier 7 met Product 14)
INSERT INTO ProductPerLeverancier (Id, LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering, IsActief, Opmerking, DatumAangemaakt, DatumGewijzigd) VALUES
 (1, 1, 1, '2023-04-09', 23, '2023-04-16', 1, NULL, NOW(6), NOW(6))
,(2, 1, 1, '2023-04-18', 21, '2023-04-25', 1, NULL, NOW(6), NOW(6))
,(3, 1, 2, '2023-04-09', 12, '2023-04-16', 1, NULL, NOW(6), NOW(6))
,(4, 1, 3, '2023-04-10', 11, '2023-04-17', 1, NULL, NOW(6), NOW(6))
,(5, 2, 4, '2023-04-14', 16, '2023-04-21', 1, NULL, NOW(6), NOW(6))
,(6, 2, 4, '2023-04-21', 23, '2023-04-28', 1, NULL, NOW(6), NOW(6))
,(7, 2, 5, '2023-04-14', 45, '2023-04-21', 1, NULL, NOW(6), NOW(6))
,(8, 2, 6, '2023-04-14', 30, '2023-04-21', 1, NULL, NOW(6), NOW(6))
,(9, 3, 7, '2023-04-12', 12, '2023-04-19', 1, NULL, NOW(6), NOW(6))
,(10, 3, 7, '2023-04-19', 23, '2023-04-26', 1, NULL, NOW(6), NOW(6))
,(11, 3, 8, '2023-04-10', 12, '2023-04-17', 1, NULL, NOW(6), NOW(6))
,(12, 3, 9, '2023-04-11', 1, '2023-04-18', 1, NULL, NOW(6), NOW(6))
,(13, 4, 10, '2023-04-16', 24, '2023-04-30', 1, NULL, NOW(6), NOW(6))
,(14, 5, 11, '2023-04-10', 47, '2023-04-17', 1, NULL, NOW(6), NOW(6))
,(15, 5, 11, '2023-04-19', 60, '2023-04-26', 1, NULL, NOW(6), NOW(6))
,(16, 5, 12, '2023-04-11', 45, NULL, 1, NULL, NOW(6), NOW(6))
,(17, 5, 13, '2023-04-12', 23, NULL, 1, NULL, NOW(6), NOW(6))
,(18, 7, 14, '2023-04-14', 20, NULL, 1, NULL, NOW(6), NOW(6));

-- ==============================================================================
-- DEEL 4: STORED PROCEDURES (Voor Opdracht 4)
-- ==============================================================================

-- Stored Procedure 1: Overzicht Producten met Allergenen (gesorteerd A-Z + pagination)
DROP PROCEDURE IF EXISTS spGetProductAllergenenOverzicht;
DELIMITER //
CREATE PROCEDURE spGetProductAllergenenOverzicht(
    IN p_AllergeenId INT,
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT 
         p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,a.Id AS AllergeenId
        ,a.Naam AS AllergeenNaam
        ,a.Omschrijving AS Omschrijving
        ,m.AantalAanwezig
        ,ppl.LeverancierId
    FROM ProductPerAllergeen ppa
    INNER JOIN Product p ON ppa.ProductId = p.Id
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    LEFT JOIN Magazijn m ON p.Id = m.ProductId
    LEFT JOIN (
        SELECT ProductId, MIN(LeverancierId) AS LeverancierId
        FROM ProductPerLeverancier
        GROUP BY ProductId
    ) ppl ON p.Id = ppl.ProductId
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a.Id = p_AllergeenId)
    ORDER BY p.Naam ASC, a.Naam ASC
    LIMIT p_Limit OFFSET p_Offset;
END //
DELIMITER ;

-- Stored Procedure 2: Totaal aantal Producten met Allergenen (voor pagination)
DROP PROCEDURE IF EXISTS spCountProductAllergenenOverzicht;
DELIMITER //
CREATE PROCEDURE spCountProductAllergenenOverzicht(
    IN p_AllergeenId INT
)
BEGIN
    SELECT COUNT(*) AS TotalCount
    FROM ProductPerAllergeen ppa
    INNER JOIN Product p ON ppa.ProductId = p.Id
    INNER JOIN Allergeen a ON ppa.AllergeenId = a.Id
    WHERE (p_AllergeenId IS NULL OR p_AllergeenId = 0 OR a.Id = p_AllergeenId);
END //
DELIMITER ;

-- Stored Procedure 3: Leverancier- en Contactgegevens ophalen voor een specifiek product
DROP PROCEDURE IF EXISTS spGetLeverancierDetailsByProductId;
DELIMITER //
CREATE PROCEDURE spGetLeverancierDetailsByProductId(
    IN p_ProductId INT
)
BEGIN
    SELECT 
         p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,l.Id AS LeverancierId
        ,l.Naam AS LeverancierNaam
        ,l.ContactPersoon
        ,l.Mobiel
        ,l.ContactId
        ,c.Stad
        ,c.Straat
        ,c.Huisnummer
        ,c.Postcode
    FROM Product p
    INNER JOIN ProductPerLeverancier ppl ON p.Id = ppl.ProductId
    INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
    LEFT JOIN Contact c ON l.ContactId = c.Id
    WHERE p.Id = p_ProductId
    LIMIT 1;
END //
DELIMITER ;
