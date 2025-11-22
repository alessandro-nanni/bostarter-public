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

$nomeProgetto = $_GET['progetto'] ?? '';
if (!$nomeProgetto) {
    die("Errore: progetto non specificato.");
}


$competenze = getCompetenze();
$profiliConSkill = getProfiliProgetto($nomeProgetto);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/skills.css">
    <link rel="stylesheet" href="styles/add_profiles.css">
    <title>Aggiungi Profilo</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main>
    <h1><i class="fas fa-brain title-icon"></i> Profili del progetto <?= htmlspecialchars($nomeProgetto) ?></h1>

    <?php foreach ($profiliConSkill as $profilo): ?>
        <div class="profiloBox">
            <h2><?= htmlspecialchars($profilo['nome']) ?></h2>
            <ul class="ul-lists">
                <?php foreach ($profilo['skills'] as $skill): ?>
                    <li><?= htmlspecialchars($skill['nomeCompetenza']) ?> - livello <?= $skill['livello'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>

    <div class="create-profile">
        <h2>Aggiungi un nuovo profilo</h2>
        <form class="formProfile" method="post"
              action="../backend/add_profiles.php?progetto=<?= urlencode($nomeProgetto) ?>">
            <div class="formGroup">
                <label for="nomeProfilo">Nome profilo:</label>
                <input type="text" id="nomeProfilo" name="nomeProfilo" required>
            </div>

            <h3>Skill del profilo</h3>
            <div id="skillsContainer">
                <div class="skillRow">
                    <label>
                        <select name="competenze[]" required>
                            <option value="">Seleziona competenza...</option>
                            <?php foreach ($competenze as $comp): ?>
                                <option value="<?= htmlspecialchars($comp['nome']) ?>">
                                    <?= htmlspecialchars($comp['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label>
                        <select name="livelli[]" required>
                            <?php for ($i = 0; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </label>
                </div>
            </div>

            <button class="btnSubmit" type="button" onclick="aggiungiRigaSkill()">
                <i class="fas fa-plus"></i> Aggiungi altra skill
            </button>

            <button class="btnSubmit" type="submit">
                <i class="fas fa-plus"></i> Crea Profilo
            </button>
        </form>
    </div>

    <button type="button" class="btnSubmit" onclick="window.location.href='projects.php'">Fine</button>


</main>
<script src="js/addSkillRow.js"></script>
</body>
</html>
