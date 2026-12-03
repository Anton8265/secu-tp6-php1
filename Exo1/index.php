<?php //le script commence par <?php  vu dans slide 58
//tableau associatif vu dans slide 64
$etudiantNote = array(
    'JOHN' => 9,
    'BOB' => 15.5,
    'RAYANE' => 7,
    'ROSIE' => 13,
);
//declaration d'une fonction avec parametres et valeur de retour vu dans slide 71
function estAdmissible($note){
    if($note >= 10){ // >= operateur vu dans slide 66
        return true; //if and else vu dans slide 67 et type bool en slide 60
    } else {
        return false;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 : Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>        
        <?php //on melange php avec html slide 27
        //boucle foreach sur un tableau slide 69
        foreach($etudiantNote as $etudiant => $note){
            if(estAdmissible($note)){ //la condition et appel de fonction vu dans slide 71
                $couleur = "rgb(136,248,136)"
            } else {
                $couleur = "rgb(251,173,173)"
            }
            echo "<tr classe='row'>";//echo pour generer le html vu dans slide 25 et 60
            echo "    <td class='etud'>$etudiant</td>";
            echo "    <td class='note' style ='background-color:$couleur;'>$note</td>";
            echo "</tr>";    
        }
        ?>
    </table>
</body>
</html>