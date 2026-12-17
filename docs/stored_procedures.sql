-- ==============================================================================
-- Stored Procedures: BE-opdracht 03 - Wijzigen Leverancier
-- Auteur: KadhimH
-- Datum: 04-11-2026
-- ==============================================================================

USE Jamin;

-- ------------------------------------------------------------------------------
-- 1. Overzicht Leveranciers met Server-side Pagination (Max 4 per pagina)
-- ------------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS spGetLeveranciersOverzichtPaginated;
DELIMITER //
CREATE PROCEDURE spGetLeveranciersOverzichtPaginated(IN p_Limit INT, IN p_Offset INT)
BEGIN
    SELECT 
         Id
        ,Naam
        ,ContactPersoon
        ,LeverancierNummer
        ,Mobiel
    FROM Leverancier
    ORDER BY Id ASC
    LIMIT p_Limit OFFSET p_Offset;
END //
DELIMITER ;

-- ------------------------------------------------------------------------------
-- 2. Leverancier Details ophalen (inclusief Contact- / Adresgegevens)
-- ------------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS spGetLeverancierDetailsById;
DELIMITER //
CREATE PROCEDURE spGetLeverancierDetailsById(IN p_LeverancierId INT)
BEGIN
    SELECT 
         l.Id AS LeverancierId
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,c.Id AS ContactId
        ,c.Straat AS Straatnaam
        ,c.Huisnummer
        ,c.Postcode
        ,c.Stad
    FROM Leverancier l
    LEFT JOIN Contact c ON l.ContactId = c.Id
    WHERE l.Id = p_LeverancierId;
END //
DELIMITER ;

-- ------------------------------------------------------------------------------
-- 3. Wijzig Leveranciergegevens en Contactgegevens
-- ------------------------------------------------------------------------------
DROP PROCEDURE IF EXISTS spWijzigLeverancier;
DELIMITER //
CREATE PROCEDURE spWijzigLeverancier(
    IN p_LeverancierId INT,
    IN p_Naam VARCHAR(100),
    IN p_ContactPersoon VARCHAR(100),
    IN p_LeverancierNummer VARCHAR(20),
    IN p_Mobiel VARCHAR(20),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(20),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    DECLARE v_ContactId INT;

    -- Haal het gekoppelde ContactId op
    SELECT ContactId INTO v_ContactId
    FROM Leverancier
    WHERE Id = p_LeverancierId;

    -- Update Leverancier
    UPDATE Leverancier
    SET Naam = p_Naam,
        ContactPersoon = p_ContactPersoon,
        LeverancierNummer = p_LeverancierNummer,
        Mobiel = p_Mobiel,
        DatumGewijzigd = NOW(6)
    WHERE Id = p_LeverancierId;

    -- Update of Insert Contact
    IF v_ContactId IS NOT NULL THEN
        UPDATE Contact
        SET Straat = p_Straat,
            Huisnummer = p_Huisnummer,
            Postcode = p_Postcode,
            Stad = p_Stad,
            DatumGewijzigd = NOW(6)
        WHERE Id = v_ContactId;
    ELSE
        INSERT INTO Contact (Straat, Huisnummer, Postcode, Stad, IsActief, DatumAangemaakt, DatumGewijzigd)
        VALUES (p_Straat, p_Huisnummer, p_Postcode, p_Stad, 1, NOW(6), NOW(6));

        UPDATE Leverancier
        SET ContactId = LAST_INSERT_ID()
        WHERE Id = p_LeverancierId;
    END IF;
END //
DELIMITER ;

-- ==============================================================================
-- Stored Procedures: BE-opdracht 04 - Overzicht Allergenen
-- Auteur: KadhimH
-- Datum: 27-11-2026
-- ==============================================================================

-- ------------------------------------------------------------------------------
-- 4. Overzicht Producten met Allergenen (met filter op allergeen + pagination)
-- ------------------------------------------------------------------------------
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

-- ------------------------------------------------------------------------------
-- 5. Totaal aantal Producten met Allergenen tellen (voor pagination)
-- ------------------------------------------------------------------------------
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

-- ------------------------------------------------------------------------------
-- 6. Leverancier- en Contactgegevens ophalen voor een specifiek product
-- ------------------------------------------------------------------------------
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



-- ==============================================================================
-- BE-OPDRACHT 05: OVERZICHT GELEVERDE PRODUCTEN (Stored Procedures)
-- ==============================================================================

DROP PROCEDURE IF EXISTS spGetGeleverdeProductenOverzicht;
DELIMITER //
CREATE PROCEDURE spGetGeleverdeProductenOverzicht(
    IN p_StartDatum DATE,
    IN p_EindDatum DATE,
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT
         l.Id AS LeverancierId
        ,l.Naam AS LeverancierNaam
        ,l.ContactPersoon
        ,p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,SUM(ppl.Aantal) AS TotaalGeleverd
    FROM ProductPerLeverancier ppl
    INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
    INNER JOIN Product p ON ppl.ProductId = p.Id
    WHERE ppl.DatumLevering <= CURDATE()
      AND (p_StartDatum IS NULL OR ppl.DatumLevering >= p_StartDatum)
      AND (p_EindDatum IS NULL OR ppl.DatumLevering <= p_EindDatum)
    GROUP BY l.Id, l.Naam, l.ContactPersoon, p.Id, p.Naam
    ORDER BY l.Naam ASC, p.Naam ASC
    LIMIT p_Limit OFFSET p_Offset;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS spCountGeleverdeProductenOverzicht;
DELIMITER //
CREATE PROCEDURE spCountGeleverdeProductenOverzicht(
    IN p_StartDatum DATE,
    IN p_EindDatum DATE
)
BEGIN
    SELECT COUNT(*) AS TotalCount
    FROM (
        SELECT l.Id, p.Id AS ProductId
        FROM ProductPerLeverancier ppl
        INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
        INNER JOIN Product p ON ppl.ProductId = p.Id
        WHERE ppl.DatumLevering <= CURDATE()
          AND (p_StartDatum IS NULL OR ppl.DatumLevering >= p_StartDatum)
          AND (p_EindDatum IS NULL OR ppl.DatumLevering <= p_EindDatum)
        GROUP BY l.Id, p.Id
    ) AS grouped_deliveries;
END //
DELIMITER ;

DROP PROCEDURE IF EXISTS spGetSpecificatieGeleverdProduct;
DELIMITER //
CREATE PROCEDURE spGetSpecificatieGeleverdProduct(
    IN p_ProductId INT,
    IN p_StartDatum DATE,
    IN p_EindDatum DATE
)
BEGIN
    SELECT
         p.Id AS ProductId
        ,p.Naam AS ProductNaam
        ,p.Barcode
        ,l.Id AS LeverancierId
        ,l.Naam AS LeverancierNaam
        ,l.ContactPersoon
        ,l.Mobiel
        ,ppl.DatumLevering
        ,ppl.Aantal
    FROM ProductPerLeverancier ppl
    INNER JOIN Product p ON ppl.ProductId = p.Id
    INNER JOIN Leverancier l ON ppl.LeverancierId = l.Id
    WHERE p.Id = p_ProductId
      AND ppl.DatumLevering <= CURDATE()
      AND (p_StartDatum IS NULL OR ppl.DatumLevering >= p_StartDatum)
      AND (p_EindDatum IS NULL OR ppl.DatumLevering <= p_EindDatum)
    ORDER BY ppl.DatumLevering DESC;
END //
DELIMITER ;
