use bostarter;

## User ##

DELIMITER $$
CREATE PROCEDURE GetUserByEmail(
    IN _email VARCHAR(255),
    IN _tipo ENUM ('admin', 'user_creator'),
    IN _codice INT
)
BEGIN
    IF _tipo = 'admin' THEN
        SELECT u.password, u.nickname, u.nome, u.cognome
        FROM Utente u
                 JOIN Amministratore a ON u.email = a.email
        WHERE u.email = _email
          AND a.codice = _codice;
    ELSE
        SELECT u.password, u.nickname, u.nome, u.cognome
        FROM Utente u
        WHERE u.email = _email
          AND NOT EXISTS (SELECT 1 FROM Amministratore a WHERE a.email = u.email);
    END IF;
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE RegisterUser(
    IN _email VARCHAR(255),
    IN _password VARCHAR(255),
    IN _nickname VARCHAR(100),
    IN _nome VARCHAR(100),
    IN _cognome VARCHAR(100),
    IN _annoN INT,
    IN _luogo VARCHAR(100)
)
BEGIN
    # Controllo se la mail è già utilizzata
    IF EXISTS (SELECT 1 FROM Utente WHERE email = _email) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Email già in uso';
    ELSE
        INSERT INTO Utente (email, password, nickname, nome, cognome, annoNascita, luogoNascita)
        VALUES (_email,
                _password,
                _nickname,
                _nome,
                _cognome,
                _annoN,
                _luogo);
    END IF;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE RegisterCreator(
    IN _email VARCHAR(255)
)
BEGIN
    INSERT INTO Creator (email)
    VALUES (_email);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE RegisterAdmin(
    IN _email VARCHAR(255),
    in _codice int
)
BEGIN
    INSERT INTO amministratore (email, codice)
    VALUES (_email, _codice);
END$$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetUserFullInfo(IN _email VARCHAR(255))
BEGIN
    SELECT u.email,
           u.password,
           u.nickname,
           u.nome,
           u.cognome,
           u.luogoNascita,
           u.annoNascita,
           CASE
               WHEN a.email IS NOT NULL THEN 'Admin'
               WHEN c.email IS NOT NULL THEN 'Creator'
               ELSE 'User'
               END AS tipo_account
    FROM Utente u
             LEFT JOIN Amministratore a ON u.email = a.email
             LEFT JOIN Creator c ON u.email = c.email
    WHERE u.email = _email;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE IsCreator(IN _userEmail VARCHAR(255))
BEGIN
    SELECT 1
    FROM creator
    WHERE email = _userEmail
    LIMIT 1;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE IsAdmin(IN _userEmail VARCHAR(255))
BEGIN
    SELECT 1
    FROM amministratore
    WHERE email = _userEmail
    LIMIT 1;
END $$
DELIMITER ;


## Progetto ##

DELIMITER $$
CREATE PROCEDURE RegisterProject(
    IN _nome VARCHAR(200),
    IN _dataLimite DATE,
    IN _descrizione VARCHAR(1023),
    IN _budget DOUBLE,
    IN _emailCreator VARCHAR(255),
    IN _tipo ENUM ('hardware','software')
)
BEGIN
    INSERT INTO progetto (nome, dataLimite, descrizione, budget, emailCreator, tipo)
    VALUES (_nome, _dataLimite, _descrizione, _budget, _emailCreator, _tipo);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE RegisterPhoto(
    IN _nomeProgetto VARCHAR(200),
    IN _url LONGBLOB
)
BEGIN
    INSERT INTO foto (url, nomeProgetto)
    VALUES (_url, _nomeProgetto);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetAllProjects()
BEGIN
    SELECT nome, descrizione, budget, emailCreator
    FROM progetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetFirstPhotoByProject(IN projectName VARCHAR(255))
BEGIN
    SELECT url
    FROM foto
    WHERE nomeProgetto = projectName
    LIMIT 1;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetAllPhotosByProject(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT url
    FROM foto
    WHERE nomeProgetto = _nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetProjectByName(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT p.*, u.email AS creatorEmail, u.nome AS creatorNome, u.cognome AS creatorCognome
    FROM progetto p
             JOIN creator c ON p.emailCreator = c.email
             JOIN utente u ON c.email = u.email
    WHERE p.nome = _nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE CheckHardware(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT tipo = 'hardware' AS isHardware
    FROM progetto
    WHERE nome = _nomeProgetto
    LIMIT 1;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetLastProject()
BEGIN
    SELECT *
    FROM Progetto
    ORDER BY dataInserimento DESC
    LIMIT 1;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetExpiringProject()
BEGIN
    SELECT *
    FROM progetto
    WHERE dataLimite >= CURDATE()
    ORDER BY dataLimite
    LIMIT 1;
END$$
DELIMITER ;


## Finanziamento ##
DELIMITER $$
CREATE PROCEDURE GetProjectFinancing(
    IN _nomeProgetto VARCHAR(200)
)
BEGIN
    SELECT SUM(importo) AS totaleFinanziato
    FROM finanziamento
    WHERE nomeProgetto = _nomeProgetto
    GROUP BY nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE RegisterFinancing(
    IN _email VARCHAR(255),
    IN _progetto VARCHAR(200),
    IN _importo DOUBLE,
    IN _reward INT
)
BEGIN
    INSERT INTO finanziamento (emailUtente, data, nomeProgetto, importo, codiceReward)
    VALUES (_email, NOW(), _progetto, _importo, _reward);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetFinancingByProject(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT f.data, f.importo, u.nickname
    FROM finanziamento f
             JOIN utente u ON f.emailUtente = u.email
    WHERE f.nomeProgetto = _nomeProgetto
    ORDER BY f.data DESC;
END $$
DELIMITER ;


## Reward ##

DELIMITER $$
CREATE PROCEDURE CreateReward(
    IN _descrizione VARCHAR(1023),
    IN _url LONGBLOB,
    IN _progetto VARCHAR(200)
)
BEGIN
    INSERT INTO Reward (descrizione, url, nomeProgetto)
    VALUES (_descrizione, _url, _progetto);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetRewardsByProject(IN _nomeProgetto VARCHAR(200))
BEGIN
    SELECT r.codice,
           r.descrizione,
           r.url,
           IF(f.codiceReward IS NOT NULL, 1, 0) AS alreadyTaken
    FROM reward r
             LEFT JOIN finanziamento f ON r.codice = f.codiceReward
    WHERE r.nomeProgetto = _nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetUserRewards(IN _email VARCHAR(255))
BEGIN
    SELECT r.codice, r.descrizione, r.url, f.nomeProgetto, f.importo, f.data
    FROM finanziamento f
             JOIN reward r ON f.codiceReward = r.codice
    WHERE f.emailUtente = _email;
END $$
DELIMITER ;


## Competenze/skill ##

DELIMITER $$
CREATE PROCEDURE AddCompetence(
    IN _nome VARCHAR(255),
    IN _emailAdmin VARCHAR(255)
)
BEGIN
    INSERT INTO competenza (nome, emailAdmin)
    VALUES (_nome, _emailAdmin);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetCompetence()
BEGIN
    SELECT nome FROM competenza;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetUserSkills(IN _emailUtente VARCHAR(255))
BEGIN
    SELECT s.id,
           s.livello,
           c.nome AS competenza
    FROM skillUtenti su
             JOIN skill s ON su.idSkill = s.id
             JOIN competenza c ON s.nomeCompetenza = c.nome
    WHERE su.emailUtente = _emailUtente;
END $$
DELIMITER ;


DELIMITER $$
# IL db funziona anche se un utente ha skill con stessa competenza,
# ma livello diverso. Ma per correttezza abbiamo fatto che inserendo una
# skill con competenza già esistente, si aggiorna solamente il livello e
# non se ne crea una nuova.
CREATE PROCEDURE AddSkill(
    IN _nomeCompetenza VARCHAR(255),
    IN _emailUtente VARCHAR(255),
    IN _livello INT
)
BEGIN
    DECLARE idSkillEsistente INT;

    # controllo se la skill esiste
    SELECT id
    INTO idSkillEsistente
    FROM skill
    WHERE nomeCompetenza = _nomeCompetenza
    LIMIT 1;

    # se non esiste la creo e la collego all'utente
    IF idSkillEsistente IS NULL THEN
        INSERT INTO skill (nomeCompetenza, livello)
        VALUES (_nomeCompetenza, _livello);
        SET idSkillEsistente = LAST_INSERT_ID();

        INSERT INTO skillUtenti (emailUtente, idSkill)
        VALUES (_emailUtente, idSkillEsistente);

        # se esiste già aggiorno il collegamento
    ELSE
        UPDATE skill
        SET livello = _livello
        WHERE id = idSkillEsistente;

        # controllo duplicati nella tabella skillUtenti
        IF NOT EXISTS (SELECT 1
                       FROM skillUtenti
                       WHERE emailUtente = _emailUtente
                         AND idSkill = idSkillEsistente) THEN
            INSERT INTO skillUtenti (emailUtente, idSkill)
            VALUES (_emailUtente, idSkillEsistente);
        END IF;
    END IF;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetSkillId(
    IN _nomeCompetenza VARCHAR(255),
    IN _livello INT
)
BEGIN
    SELECT id
    FROM skill
    WHERE nomeCompetenza = _nomeCompetenza
      AND livello = _livello
    LIMIT 1;
END $$
DELIMITER ;


## Componenti ##

DELIMITER $$
CREATE PROCEDURE GetComponents(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT nome, prezzo, descrizione, quantita
    FROM componente
    WHERE nomeProgetto = _nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE AddComponent(
    IN _nomeComp VARCHAR(255),
    IN _prezzo DECIMAL(10, 2),
    IN _descrizione TEXT,
    IN _quantita INT,
    IN _nomeProgetto VARCHAR(255)
)
BEGIN
    INSERT INTO componente (nome, prezzo, descrizione, quantita, nomeProgetto)
    VALUES (_nomeComp, _prezzo, _descrizione, _quantita, _nomeProgetto);
END $$
DELIMITER ;


## Commento/Risposta ##

DELIMITER $$
CREATE PROCEDURE CreateComment(
    IN _testo VARCHAR(1023),
    IN _progetto VARCHAR(200),
    IN _utente VARCHAR(255)
)
BEGIN
    INSERT INTO commento (dataCommento, testo, nomeProgetto, emailUtente)
    VALUES (NOW(), _testo, _progetto, _utente);
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE ReplyComment(
    IN _id INT,
    IN _risposta VARCHAR(511)
)
BEGIN
    UPDATE commento
    SET testoRisposta = _risposta
    WHERE id = _id;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetComments(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT id, emailUtente, testo, datacommento, testoRisposta
    FROM commento
    WHERE nomeProgetto = _nomeProgetto;
END $$
DELIMITER ;


## Profili/candidature ##

DELIMITER $$
CREATE PROCEDURE GetProjectProfiles(IN _nomeProgetto VARCHAR(255))
BEGIN
    SELECT p.id, p.nome
    FROM profilo p
             JOIN profiliRichiesti pr ON pr.idProfilo = p.id
    WHERE pr.nomeProgettoSoftware = _nomeProgetto
    ORDER BY p.id DESC;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetProfileSkills(IN _idProfilo INT)
BEGIN
    SELECT s.nomeCompetenza, s.livello
    FROM skillDomandate sd
             JOIN skill s ON sd.idSkill = s.id
    WHERE sd.idProfilo = _idProfilo;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetUserApply(IN _email VARCHAR(255))
BEGIN
    SELECT p.nome                  AS nomeProfilo,
           pr.nomeProgettoSoftware AS nomeProgetto
    FROM candidatura c
             JOIN profilo p ON c.idProfilo = p.id
             JOIN profiliRichiesti pr ON p.id = pr.idProfilo
    WHERE c.emailUtente = _email
      AND c.stato = 'accettata';
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetUserApplications(
    IN _emailUtente VARCHAR(255),
    IN _nomeProgetto VARCHAR(200)
)
BEGIN
    SELECT c.idProfilo
    FROM candidatura c
             JOIN profiliRichiesti pr
                  ON c.idProfilo = pr.idProfilo
    WHERE c.emailUtente = _emailUtente
      AND pr.nomeProgettoSoftware = _nomeProgetto;
END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE AcceptCandidature(
    IN _emailUtente   VARCHAR(255),
    IN _idProfilo     INT,
    IN _nomeProgetto  VARCHAR(200)
)
BEGIN
    # accetta
    UPDATE candidatura c
        JOIN profiliRichiesti pr
        ON pr.idProfilo = c.idProfilo
    SET c.stato = 'accettata'
    WHERE c.emailUtente = _emailUtente
      AND c.idProfilo   = _idProfilo
      AND pr.nomeProgettoSoftware = _nomeProgetto;

    # rifiuta le altre candidature
    UPDATE candidatura c2
        JOIN profiliRichiesti pr2
        ON pr2.idProfilo = c2.idProfilo
    SET c2.stato = 'rifiutata'
    WHERE c2.idProfilo = _idProfilo
      AND pr2.nomeProgettoSoftware = _nomeProgetto
      AND c2.emailUtente <> _emailUtente;

END $$
DELIMITER ;


DELIMITER $$
CREATE PROCEDURE GetCandidatureByCreator(IN _emailCreator VARCHAR(255))
BEGIN
    SELECT c.emailUtente,
           c.idProfilo,
           u.nickname AS candidato,
           p.nome     AS progetto,
           pr.nome    AS profilo,
           c.stato    AS stato_candidatura
    FROM candidatura c
             JOIN utente u ON c.emailUtente = u.email
             JOIN profilo pr ON c.idProfilo = pr.id
             JOIN profiliRichiesti prr ON pr.id = prr.idProfilo
             JOIN progetto p ON prr.nomeProgettoSoftware = p.nome
    WHERE p.emailCreator = _emailCreator
      AND c.stato = 'in attesa';
END$$
DELIMITER ;