<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/register.css">
    <title>Register</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1>Registrazione</h1>
    <form class="formRegister" action="../backend/register.php" method="post">
        <section class="sezioniForm">
            <div class="formGroup">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="formGroup">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
        </section>

        <section class="sezioniForm">
            <div class="formGroup">
                <label for="nickname">Nickname:</label>
                <input type="text" id="nickname" name="nickname" required>
            </div>
        </section>

        <section class="sezioniForm">
            <div class="formGroup">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="formGroup">
                <label for="cognome">Cognome:</label>
                <input type="text" id="cognome" name="cognome" required>
            </div>
        </section>

        <section class="sezioniForm">
            <div class="formGroup">
                <label for="annoN">Anno di nascita:</label>
                <input type="number" id="annoN" name="annoN" min="1900" max="2025" required>
            </div>

            <div class="formGroup">
                <label for="luogo">Luogo di nascita:</label>
                <input type="text" id="luogo" name="luogo" required>
            </div>
        </section>

        <section class="sezioniForm">
            <label>Seleziona il tipo di utente:</label>
            <div class="formGroup radiodiv">
                <input type="radio" id="user" name="tipo" value="user" required>
                <label for="user">User</label>
            </div>

            <div class="formGroup radiodiv">
                <input type="radio" id="creator" name="tipo" value="creator" required>
                <label for="creator">Creator</label>
            </div>

            <div class="formGroup radiodiv">
                <input type="radio" id="admin" name="tipo" value="admin" required>
                <label for="admin">Admin</label>
            </div>

        </section>


        <section class="sezioniForm" id="adminCodeSection" style="display:none;">
            <div class="formGroup">
                <label for="adminCode">Inserisci codice admin:</label>
                <input type="text" id="adminCode" name="adminCode">
            </div>
        </section>

        <button class="btnSubmit" type="submit">Registrati</button>
    </form>
</main>
<script src="js/register.js"></script>
</body>
</html>
