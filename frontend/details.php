<?php
require '../backend/get_projects.php';
require '../backend/get_project_data.php';
require_once '../backend/get_skills.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nomeProgetto = $_GET['progetto'] ?? null;
$emailLoggato = $_SESSION['email'] ?? null;

if (!$emailLoggato) {
    header("Location: login.php");
    exit;
}

// ricavo variabili dal metodo chiamato nel backend
$data = getDettagliProgetto($nomeProgetto);
$pdo = $data['pdo'];
$proj = $data['proj'];
$photos = $data['photos'];
$finanziamenti = $data['finanziamenti'];
$rewards = getRewardProgetto($pdo, $nomeProgetto);
$hardware = isHardware($nomeProgetto);
$commenti = getCommenti($pdo, $nomeProgetto);

$competenze = getCompetenze();
$profiliConSkill = getProfiliProgetto($nomeProgetto);

$componenti = getComponentiProgetto($nomeProgetto);
$skillUtente = getSkillUtenteMap($emailLoggato);
$candidatureUtente = getCandidatureUtente($emailLoggato, $nomeProgetto);

?>


<!DOCTYPE html>
<html lang="it">
<head>
    <?php include 'head.php'; ?>
    <title>Dettagli Progetto</title>
    <link rel="stylesheet" href="styles/details.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<main class="container fade">
    <?php if ($proj): ?>
    <div class="title">
        <h2><?= htmlspecialchars($proj['nome']) ?></h2>
    </div>
    <div class="foto-info">
        <?php
        if (empty($photos)) {
            $photos = ['assets/img-project.png'];
        }
        ?>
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
        <div class="info">
            <p><i class="fas fa-info-circle"></i><strong>Tipo:</strong> <?= htmlspecialchars($proj['tipo']) ?></p>
            <p><i class="fas fa-euro-sign"></i><strong>Budget:</strong> €
                <?= number_format(getFinanziamentiProgetto($pdo, $proj['nome']), 2, ',', '.') ?> /
                <?= number_format($proj['budget'], 2, ',', '.') ?>
            </p>
            <p><i class="fas fa-calendar-check"></i><strong>Data
                    limite:</strong> <?= htmlspecialchars($proj['dataLimite']) ?></p>
            <p><i class="fas fa-flag"></i><strong>Stato:</strong> <?= htmlspecialchars($proj['stato']) ?></p>

            <div class="secondarie">
                <p><i class="fas fa-calendar-plus"></i><strong>Data
                        inserimento:</strong> <?= htmlspecialchars($proj['dataInserimento']) ?></p>
                <p>
                    <i class="fas fa-user"></i><strong>Creator:</strong> <?= htmlspecialchars($proj['creatorNome'] . ' ' . $proj['creatorCognome']) ?>
                </p>
            </div>
            <?php if ($emailLoggato === $proj['creatorEmail']): ?>
                <form action="../backend/delete_project.php" method="POST">
                    <input type="hidden" name="progetto" value="<?= htmlspecialchars($proj['nome']) ?>">
                    <button type="submit" class="btnDelete">
                        <i class="fas fa-trash"></i>Cancella progetto
                    </button>
                </form>
            <?php endif; ?>
        </div>

    </div>
    <div class="contents">
        <div class="contents-info">
            <div class="description">
                <i class="fas fa-align-left"></i>
                <strong>Descrizione:</strong>
                <p><?= htmlspecialchars($proj['descrizione']) ?></p>
            </div>

            <div class="finanziamenti">
                <h3><i class="fas fa-coins"></i>Finanziamenti</h3>
                <?php if (!empty($finanziamenti)): ?>
                    <?php foreach ($finanziamenti as $f): ?>
                        <p>
                            <strong><?= htmlspecialchars($f['nickname']) ?></strong>
                            - <?= htmlspecialchars(date('d/m/Y H:i', strtotime($f['data']))) ?>
                            - € <?= number_format($f['importo'], 2, ',', '.') ?>
                        </p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nessun finanziamento effettuato per questo progetto.</p>
                <?php endif; ?>
            </div>

            <?php else: ?>
                <h2>Errore</h2>
                <p>Progetto non trovato.</p>
            <?php endif; ?>


            <?php if (!empty($rewards)): ?>
                <div class="rewards">
                    <h3><i class="fas fa-gift"></i>Rewards</h3>
                    <ul class="rewardList">
                        <?php foreach ($rewards as $r): ?>
                            <li class="rewardItem">
                                <strong><?= htmlspecialchars($r['descrizione']) ?></strong>
                                <?php if (!empty($r['url'])): ?>
                                    <img src="data:image/jpeg;base64,<?= $r['url'] ?>" alt="Reward" class="rewardImg">
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="rewards">
                    <h3><i class="fas fa-gift"></i>Rewards</h3>
                    <p>Nessuna reward inserita per questo progetto.</p>
                </div>
            <?php endif; ?>

            <?php if ($hardware): ?>
                <h3><i class="fas fa-microchip"></i>Componenti esistenti</h3>
                <?php if (empty($componenti)): ?>
                    <p>Nessuna componente inserita</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($componenti as $c): ?>
                            <li>
                                <strong><?= htmlspecialchars($c['nome']) ?></strong> -
                                Prezzo: <?= number_format($c['prezzo'], 2, ',', '.') ?> € -
                                Quantità: <?= (int)$c['quantita'] ?>
                                <?= htmlspecialchars($c['descrizione']) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php else: ?>
                <h3><i class="fas fa-brain"></i>Profili richiesti</h3>

                <?php foreach ($profiliConSkill as $profilo): ?>
                    <div class="profiloBox">
                        <h2><?= htmlspecialchars($profilo['nome']) ?></h2>
                        <ul>
                            <?php foreach ($profilo['skills'] as $skill): ?>
                                <li><?= htmlspecialchars($skill['nomeCompetenza']) ?> -
                                    livello <?= $skill['livello'] ?></li>
                            <?php endforeach; ?>
                        </ul>


                        <?php
                        // controllo se l'utente soddisfa tutte le competenze
                        $puoCandidarsi = true;
                        foreach ($profilo['skills'] as $skillRichiesta) {
                            $nomeComp = $skillRichiesta['nomeCompetenza'];
                            $livelloRichiesto = $skillRichiesta['livello'];

                            if (!isset($skillUtente[$nomeComp]) ||
                                $skillUtente[$nomeComp] < $livelloRichiesto) {
                                $puoCandidarsi = false;
                                break;
                            }
                        }
                        ?>

                        <?php if ($puoCandidarsi && $emailLoggato !== $proj['creatorEmail']): ?>
                            <?php if (isset($candidatureUtente[$profilo['id']])): ?>
                                <p><em><i class="fas fa-user-check"></i>Già candidato per questo profilo</em></p>
                            <?php else: ?>
                                <form action="../backend/apply_to_profile.php?progetto=<?= urlencode($nomeProgetto) ?>"
                                      method="POST">
                                    <input type="hidden" name="idProfilo"
                                           value="<?= htmlspecialchars($profilo['id']) ?>">
                                    <input type="hidden" name="progetto" value="<?= htmlspecialchars($nomeProgetto) ?>">
                                    <button type="submit" class="btnSubmit">Candidati</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>

        <div class="contents-comments">
            <h3><i class="fas fa-comment-dots"></i>Commenti</h3>

            <div class="comments-list">
                <?php if (!empty($commenti)): ?>
                    <?php foreach ($commenti as $c): ?>
                        <div class="comment">
                            <strong><?= htmlspecialchars($c['emailUtente']) ?></strong>
                            <p><?= htmlspecialchars($c['testo']) ?></p>
                            <small><?= htmlspecialchars($c['datacommento']) ?></small>

                            <?php if (!empty($c['testoRisposta'])): ?>
                                <div class="comment-reply">
                                    <p><strong>Risposta del creator:</strong></p>
                                    <p><?= htmlspecialchars($c['testoRisposta']) ?></p>
                                </div>
                            <?php elseif (($emailLoggato ?? '') === ($proj['creatorEmail'] ?? '')): ?>
                                <form action="../backend/reply_comment.php" method="POST" class="reply-form">
                                    <input type="hidden" name="commentId"
                                           value="<?= htmlspecialchars($c['id'] ?? '') ?>">
                                    <input type="hidden" name="progetto" value="<?= htmlspecialchars($nomeProgetto) ?>">
                                    <label>
                                        <input type="text" name="risposta" placeholder="Scrivi una risposta..."
                                               required>
                                    </label>
                                    <button type="submit" class="btnSubmit"><i class="fas fa-reply" id="reply"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nessun commento ancora.</p>
                <?php endif; ?>
            </div>
            <?php if ($emailLoggato && $emailLoggato !== $proj['creatorEmail']): ?>
                <form action="../backend/add_comments.php" method="POST" class="comment-input">
                    <input type="hidden" name="progetto" value="<?= htmlspecialchars($nomeProgetto) ?>">
                    <label>
                        <input type="text" name="testo" placeholder="Scrivi un commento..." required>
                    </label>
                    <button type="submit" class="btnSubmit"><i class="fas fa-paper-plane" id="plane"></i></button>
                </form>
            <?php endif; ?>
        </div>

    </div>

</main>

<script src="js/slideshow.js"></script>
</body>
</html>
