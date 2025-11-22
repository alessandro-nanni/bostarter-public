<?php
require_once '../backend/get_projects.php';
require_once '../backend/get_project_data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$emailLoggato = $_SESSION['email'] ?? null;

if (!$emailLoggato) {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();
$progetti = getProgetti($pdo);

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/projects.css">
    <title>Projects</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<h1><i class="fa-solid fa-folder-open title-icon"></i>Lista dei progetti</h1>
<main class="container-projects fade">
    <?php foreach ($progetti as $proj): ?>
        <div class="project-card" data-project="<?= htmlspecialchars($proj['nome']) ?>">
            <?php
            $photos = getFotoProgetto($pdo, $proj['nome']);
            if (empty($photos)) {
                $photos = ['assets/img-project.png'];
            }
            ?>
            <div class="wrapper-img">
                <div class="slideshow">
                    <?php foreach ($photos as $index => $photo): ?>
                        <img src="<?= htmlspecialchars($photo) ?>"
                             alt="Foto progetto"
                             class="<?= $index === 0 ? 'active' : '' ?>">
                    <?php endforeach; ?>
                    <?php if (count($photos) > 1): ?>
                        <button class="prev" onclick="prevSlide(this)">&#10094;</button>
                        <button class="next" onclick="nextSlide(this)">&#10095;</button>
                    <?php endif; ?>
                </div>
            </div>
            <h2><?= htmlspecialchars($proj['nome']) ?></h2>
            <p><?= htmlspecialchars($proj['descrizione']) ?></p>
            <p class="italic">Budget: €
                <?= number_format(getFinanziamentiProgetto($pdo, $proj['nome']), 2, ',', '.') ?> /
                <?= number_format($proj['budget'], 2, ',', '.') ?>
            </p>
            <div class="btns-card">
                <?php if (isOpen($proj['nome'])): ?>
                    <?php if ($emailLoggato !== $proj['emailCreator']): ?>
                        <button class="btn-finanzia" onclick="financeProject('<?= htmlspecialchars($proj['nome']) ?>')">
                            <i class="fas fa-hand-holding-usd"></i><strong>Finanzia</strong>
                        </button>
                    <?php else: ?>
                        <button class="btn-finanzia" disabled>
                            <i class="fas fa-ban"></i><strong>Sei il creator</strong>
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn-finanzia" disabled>
                        <i class="fas fa-lock"></i><strong>Progetto chiuso</strong>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</main>
<script src="js/selectProject.js"></script>
<script src="js/finance.js"></script>
<script src="js/slideshow.js"></script>
</body>
</html>
