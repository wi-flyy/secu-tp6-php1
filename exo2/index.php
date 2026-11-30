<?php
// Exercice 2 : Monitoring de serveurs


// (Tableaux associatifs, vu dans le slide 64 ; tableau imbrique : valeur = tableau)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => "1"),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => "1"),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => "1"),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => "1"),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => "0"),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => "1")
);

// Fonction qui calcule le score : score = 100 - (cpu + ram) / 2
// (Fonction avec parametres et retour, vu dans le slide 71 ; operateurs arithmetiques, slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Fonction qui retourne l'etat du serveur
// (Operateurs relationnels et logiques || , vus dans  slide 66 ; conditions if/elseif/else vu dans slide 67)
function etatServeur($cpu, $ram, $score) {
    if ($cpu > 85 || $ram > 90) {
        return "CRITIQUE";
    } elseif ($score >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}

// Fonction qui retourne la couleur de fond de la ligne (conditionnelle)
// Status offline -> gris ; etat critique -> rouge ; score >= 50 -> vert ; sinon -> orange
// (Conditions if/elseif/else, vu dans le slide 67)
function couleurLigne($status, $etat) {
    if ($status == "0") {
        return "rgb(200,200,200)";   // offline -> gris
    } elseif ($etat == "CRITIQUE") {
        return "rgb(255,180,180)";   // critique -> rouge
    } elseif ($etat == "OK") {
        return "rgb(180,255,180)";   // score >= 50 -> vert
    } else {
        return "rgb(255,220,150)";   // sinon -> orange
    }
}

// Variables pour le resume (Variables, vu dans le slide 60)
$totalOnline   = 0;    // nombre de serveurs online
$sommeScores   = 0;    // somme des scores (pour la moyenne)
$meilleurScore = -1;   // meilleur score trouve
$meilleurNom   = "";   // nom du meilleur serveur
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Code HTML melange avec du PHP (vu dans les slides 18, 27 et 58) -->
    <!-- Table id="table1" avec border="1" -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>&Eacute;tat</th>
        </tr>
        <?php
        // Boucle foreach sur le tableau associatif cle => valeur (vu dans le slide 69)
        foreach ($serveurs as $nom => $infos) {

            // Acces au contenu d'un tableau associatif (vu dans le slide 64)
            $cpu    = $infos['cpu'];
            $ram    = $infos['ram'];
            $status = $infos['status'];

            // Appels de fonctions (vu dans le slide 71)
            $score   = calculerScore($cpu, $ram);
            $etat    = etatServeur($cpu, $ram, $score);
            $couleur = couleurLigne($status, $etat);

            // Texte du status : "1" -> online, "0" -> offline (condition, slide 67)
            if ($status == "1") {
                $texteStatus = "online";
                $totalOnline++;           // incrementation (vu dans le slide 66)
            } else {
                $texteStatus = "offline";
            }

            // Cumul pour le score moyen (operateur arithmetique, slide 66)
            $sommeScores = $sommeScores + $score;

            // Recherche du meilleur serveur (le meilleur score)
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }

            // Generation dynamique des lignes (slides 16, 27 et 28)
            // echo avec guillemets doubles : variables interpretees (slide 61)
            // CSS inline, tr class="row", td avec les classes serveur, cpu, ram, status, score, etat
            echo "<tr class='row' style='background-color:$couleur;'>";
            echo "<td class='serveur'>$nom</td>";
            echo "<td class='cpu'>$cpu</td>";
            echo "<td class='ram'>$ram</td>";
            echo "<td class='status'>$texteStatus</td>";
            echo "<td class='score'>$score</td>";
            echo "<td class='etat'>$etat</td>";
            echo "</tr>";
        }

        // Score moyen : count() est une fonction native sur les tableaux (vu dans le slide 65)
        $scoreMoyen = round($sommeScores / count($serveurs), 2);
        ?>
    </table>

    <h3>R&eacute;sum&eacute;</h3>
    <?php
    // Affichage du resume avec echo et concatenation avec le point (vu dans les slides 60 et 61)
    echo "<p>Serveurs online: <span id='total_online_servers'>" . $totalOnline . "</span></p>";
    echo "<p>Score moyen: <span id='moy_scores'>" . $scoreMoyen . "</span></p>";
    echo "<p>Meilleur serveur: <span id='best_serv'>" . $meilleurNom . " (" . $meilleurScore . ")</span></p>";
    ?>
</body>
</html>