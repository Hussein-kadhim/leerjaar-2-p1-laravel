-- ==============================================================================
-- UPDATE SCRIPT VOOR DATABASE `laravel` (BE-Opdracht 04 - Overzicht Allergenen)
-- Voer dit script uit in phpMyAdmin (database `laravel`) om de nieuwe testdata
-- van Opdracht 4 (Drop ninja's & Hom Ken Food) en de Stored Procedures toe te voegen.
-- ==============================================================================

USE `laravel`;

-- 1. Product 14 toevoegen (Drop ninja's)
INSERT INTO `Product` (`Id`, `Naam`, `Barcode`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`)
VALUES (14, 'Drop ninja’s', '8719587323277', b'1', NULL, NOW(6), NOW(6))
ON DUPLICATE KEY UPDATE `Naam` = 'Drop ninja’s', `Barcode` = '8719587323277';

-- 2. Leverancier 7 toevoegen (Hom Ken Food met ContactId = NULL)
INSERT INTO `Leverancier` (`Id`, `Naam`, `ContactPersoon`, `LeverancierNummer`, `Mobiel`, `ContactId`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`)
VALUES (7, 'Hom Ken Food', 'Hom Ken', 'L1029234599', '06-23458477', NULL, b'1', NULL, NOW(6), NOW(6))
ON DUPLICATE KEY UPDATE `Naam` = 'Hom Ken Food', `ContactPersoon` = 'Hom Ken', `LeverancierNummer` = 'L1029234599', `Mobiel` = '06-23458477', `ContactId` = NULL;

-- 3. ProductPerAllergeen 13 toevoegen (Drop ninja's -> Soja)
INSERT INTO `ProductPerAllergeen` (`Id`, `ProductId`, `AllergeenId`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`)
VALUES (13, 14, 5, b'1', NULL, NOW(6), NOW(6))
ON DUPLICATE KEY UPDATE `ProductId` = 14, `AllergeenId` = 5;

-- 4. ProductPerLeverancier 18 toevoegen (Hom Ken Food -> Drop ninja's)
INSERT INTO `ProductPerLeverancier` (`Id`, `LeverancierId`, `ProductId`, `DatumLevering`, `Aantal`, `DatumEerstVolgendeLevering`, `IsActief`, `Opmerking`, `DatumAangemaakt`, `DatumGewijzigd`)
VALUES (18, 7, 14, '2023-04-14', 20, NULL, b'1', NULL, NOW(6), NOW(6))
ON DUPLICATE KEY UPDATE `LeverancierId` = 7, `ProductId` = 14, `DatumLevering` = '2023-04-14', `Aantal` = 20, `DatumEerstVolgendeLevering` = NULL;

-- 5. Stored Procedure 1: Overzicht Producten met Allergenen (A-Z + pagination)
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

-- 6. Stored Procedure 2: Totaal aantal tellen voor pagination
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

-- 7. Stored Procedure 3: Leverancier- en Contactgegevens ophalen voor een product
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
