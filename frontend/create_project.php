<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <link rel="stylesheet" href="styles/create_project.css">
    <title>Crea Progetto</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="fade">
    <h1><i class="fas fa-file-lines title-icon"></i>Crea il tuo Progetto</h1>
    <form class="formProject" action="../backend/create_project.php" method="post" enctype="multipart/form-data">

        <section class="sezioniForm">
            <div class="formGroup">
                <label for="nome">Nome progetto:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="photos">Seleziona foto:</label>
                <input type="file" id="photos" name="photos[]" accept="image/*" multiple>
            </div>

            <div class="formGroup">
                <label for="desc">Descrizione progetto:</label>
                <textarea id="desc" name="desc" rows="5" cols="40" placeholder="Scrivi qui..."></textarea>
            </div>
        </section>

        <section class="sezioniForm">
            <div class="formGroup">
                <label for="dataLimite">Data limite:</label>
                <input type="date" id="dataLimite" name="dataLimite" required>
            </div>

            <div class="formGroup">
                <label for="budget" class="budget-lbl">Budget:</label>
                <input type="number" id="budget" name="budget" required>
            </div>
        </section>

        <section class="sezioniForm">
            <label>Tipologia:</label>
            <div class="formGroup radiodiv">
                <input type="radio" id="hardware" name="tipo" value="hardware" required>
                <label for="hardware">Hardware</label>
            </div>

            <div class="formGroup radiodiv">
                <input type="radio" id="software" name="tipo" value="software" required>
                <label for="software">Software</label>
            </div>
        </section>

        <button class="btnSubmit" type="submit"><i class="fas fa-file-circle-plus"></i>Crea progetto</button>
    </form>

</main>


</body>
</html>
