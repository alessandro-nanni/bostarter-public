<?php
require_once '../backend/get_user.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar">
    <ul class="nav">
        <li>
            <a class="title-logo" href="index.php">
                <h1 class="title-logo">BOSTARTER</h1>
            </a>
        </li>
        <?php if (isset($_SESSION['email'])): ?>
            <!-- Utente loggato -->
            <li><a href="projects.php">Progetti</a></li>

            <?php if (isCreator()): ?>
                <li><a href="create_project.php">Crea progetto</a></li>
                <li><a href="applications.php">Candidature</a></li>
            <?php endif; ?>

            <?php if (isAdmin()): ?>
                <li><a href="add_competence.php">Aggiungi competenza</a></li>
            <?php endif; ?>

            <li><a href="add_skill.php">Inserisci Skill</a></li>

            <li><a href="stats.php">Statistiche</a></li>

            <li class="user-profile">
                <div class="display-profile">
                    <i class="fa fa-user"></i><span class="italic"><?php echo $_SESSION['nickname'] ?></span>
                </div>
                <ul class="dropdown">
                    <li><a href="profile.php">Profilo</a></li>
                    <li><a href="../backend/logout.php">Logout</a></li>
                </ul>
            </li>

        <?php else: ?>
            <!-- Utente non loggato -->
            <li><a href="login.php">Accedi</a></li>
            <li><a href="register.php">Registrati</a></li>
        <?php endif; ?>

    </ul>
</nav>
