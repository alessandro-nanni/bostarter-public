<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/login.css">
    <title>Login</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1>Login</h1>
    <form class="formLogin" action="../backend/login.php" method="post">
        <section class="sezioniForm">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </section>

        <section class="sezioniForm">
            <label>Seleziona il tipo di utente:</label>
            <div class="formGroup radiodiv">
                <input type="radio" id="user_creator" name="tipo" value="user_creator" required>
                <label for="user_creator">User/Creator</label>
            </div>

            <div class="formGroup radiodiv">
                <input type="radio" id="admin" name="tipo" value="admin" required>
                <label for="admin">Admin</label>
            </div>
        </section>

        <section class="sezioniForm" id="adminCodeSection" style="display:none;">
            <div class="formGroup divCode">
                <label for="adminCode">Inserisci codice admin:</label>
                <input type="text" id="adminCode" name="adminCode">
            </div>
        </section>

        <button class="btnSubmit" type="submit">Accedi</button>
    </form>
</main>
<script src="js/login.js"></script>

</body>
</html>
