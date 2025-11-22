use bostarter;

CREATE VIEW Top3Creator AS
SELECT nickname
FROM (SELECT u.nickname,
             ROW_NUMBER() OVER (ORDER BY c.affidabilita DESC) AS position
      FROM creator c
               JOIN utente u ON u.email = c.email
      WHERE c.email = u.email) classifica
WHERE position <= 3;


CREATE VIEW Top3Projects AS
SELECT nome, differenza
FROM (SELECT p.nome,
             (p.budget - IFNULL(SUM(f.importo), 0))                              AS differenza,
             ROW_NUMBER() OVER (ORDER BY (p.budget - IFNULL(SUM(f.importo), 0))) AS position
      FROM progetto p
               LEFT JOIN finanziamento f ON f.nomeProgetto = p.nome
      WHERE p.stato = 'aperto'
      GROUP BY p.nome, p.budget) classifica
WHERE position <= 3;


CREATE VIEW Top3Financiers AS
SELECT nickname
FROM (SELECT u.nickname,
             ROW_NUMBER() OVER (ORDER BY SUM(f.importo) DESC) AS position
      FROM utente u
               JOIN finanziamento f ON f.emailUtente = u.email
      GROUP BY u.nickname) classifica
WHERE position <= 3;
