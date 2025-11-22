DELIMITER $$
CREATE TRIGGER UpdateDenominator
    # dopo che viene inserito un nuovo progetto
    AFTER INSERT
    ON progetto
    FOR EACH ROW
BEGIN
    UPDATE creator c
    set nrProgetti   = nrProgetti + 1, # incrementa nr progetti
        # calcola la nuova affidabilità
        affidabilita = (SELECT COUNT(DISTINCT p.nome)
                        FROM progetto p
                                 INNER JOIN finanziamento f ON f.nomeProgetto = p.nome
                        WHERE p.emailCreator = c.email) / nrProgetti
    WHERE c.email = NEW.emailCreator;
END $$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER UpdateNumerator
    AFTER INSERT
    ON finanziamento
    FOR EACH ROW
BEGIN
    UPDATE creator c
    SET affidabilita = (SELECT COUNT(DISTINCT p.nome)
                        FROM progetto p
                                 INNER JOIN finanziamento f ON f.nomeProgetto = p.nome
                        WHERE p.emailCreator = c.email) / nrProgetti
    WHERE c.email = (SELECT p.emailCreator
                     FROM progetto p
                     WHERE p.nome = NEW.nomeProgetto);
END $$
DELIMITER ;


DELIMITER $$
CREATE TRIGGER CloseProjectBudget
    AFTER INSERT
    ON finanziamento
    FOR EACH ROW
BEGIN
    # se la somma dei finanziamenti è
    # maggiore del budget
    IF (SELECT SUM(importo)
        FROM finanziamento
        WHERE nomeProgetto = NEW.nomeProgetto) >=
       (SELECT budget
        FROM progetto
        WHERE nome = NEW.nomeProgetto) THEN

        UPDATE progetto
        SET stato = 'chiuso'
        WHERE nome = NEW.nomeProgetto;
    END IF;
END $$
DELIMITER ;



SET GLOBAL event_scheduler = ON;

CREATE EVENT CloseProjectDate
    ON SCHEDULE EVERY 1 second
        STARTS CURRENT_DATE + INTERVAL 1 SECOND # non a mezzanotte, ma un attimo dopo
    DO
    BEGIN
        UPDATE progetto
        SET stato = 'chiuso'
        WHERE stato = 'aperto' AND dataLimite < CURRENT_DATE;
    END;
