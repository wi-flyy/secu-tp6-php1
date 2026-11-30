<?php //dans lapremier line de php on doit ecrire <?php(vu dans le slide 58)
// Les commentaires // et /* */ sont vus dans le slide 59

// Declaration de variables (vu dans le slide 60)
// Couleurs  RGB(251,173,173) pour le rouge, RGB(136,248,136) pour le vert
$rouge = "rgb(251,173,173)";
$vert  = "rgb(136,248,136)";


// (Tableaux associatifs, vu dans le slide 64)
$etudiantsNote = array(
    'JOHN'   => 9,
    'BOB'    => 15.5,
    'RAYANE' => 7,
    'ROSIE'  => 13
);


// (Declaration d'une fonction avec parametre et retour, vu dans le slide 71)
function estAdmissible($note) {
    // Operateur relationnel >= (vu dans le slide 66) ; retourne un booleen (slide 60)
    return $note >= 10; // Fonction estAdmissible(note) : verifie si la note est >= 10
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Code HTML melange avec du PHP (vu dans les slides 18, 27 et 58) -->
    <!-- Table id="table1" avec border="1" -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        
        // (Boucle foreach, vu dans le slide 69)
        foreach ($etudiantsNote as $etudiant => $note) { // Boucle foreach qui parcourt le tableau associatif cle => valeur

            // Appel de la fonction estAdmissible (vu dans le slide 71)
            // Condition if / else (vu dans le slide 67)
            if (estAdmissible($note)) {
                $couleur = $vert;   // admissible -> vert
            } else {
                $couleur = $rouge;  // non admissible -> rouge
            }

            // Generation dynamique des lignes <tr> (slides 16, 27 et 28)
            // echo avec guillemets doubles : les variables sont interpretees (slide 61)
            // CSS inline, tr class="row", td class="etud" et class="note"
            echo "<tr class='row' style='background-color:$couleur;'>";
            echo "<td class='etud'>$etudiant</td>";
            echo "<td class='note' style='background-color:$couleur;'>$note</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>