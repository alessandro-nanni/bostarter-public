<?php
session_start();

require_once '../backend/pdo.php';
require_once '../backend/get_skills.php';

$pdo = getPDO();

$emailLoggato = $_SESSION['email'] ?? null;
if (!$emailLoggato) {
    header("Location: login.php");
    exit;
}

$competenze = getCompetenze();
$skillUtente = getSkillUtente($emailLoggato);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/create_project.css">
    <link rel="stylesheet" href="styles/skills.css">
    <title>Aggiungi Skill</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main>
    <h1><i class="fas fa-lightbulb title-icon"></i> Gestione Skill</h1>

    <h2>Le tue skill</h2>
    <?php if (empty($skillUtente)): ?>
        <p><em>Nessuna skill aggiunta</em></p>
    <?php else: ?>
        <ul class="ul-lists">
            <?php foreach ($skillUtente as $skill): ?>
                <li>
                    <?= htmlspecialchars($skill['competenza']) ?>
                    (livello: <?= $skill['livello'] ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Aggiungi una nuova skill</h2>
    <form class="formSkills" method="post" action="../backend/add_skill.php">
        <div class="sezioniForm">
            <div class="formGroup">
                <label for="competenza">Competenza:</label>
                <select id="competenza" name="competenza" required>
                    <option value="">...</option>
                    <?php foreach ($competenze as $comp): ?>
                        <option value="<?= htmlspecialchars($comp['nome']) ?>">
                            <?= htmlspecialchars($comp['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="formGroup">
                <label for="livello">Livello (0-5):</label>
                <select id="livello" name="livello" required>
                    <?php for ($i = 0; $i <= 5; $i++): ?>
                        <option value="<?= $i; ?>"><?= $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <button class="btnSubmit" type="submit"><i class="fas fa-plus"></i>Aggiungi</button>
    </form>
</main>
</body>
</html>
