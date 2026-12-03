<?php

$serveurs = [           // Tableau associatif, p64
    "api-01" => ["cpu" => 45, "ram" => 60, "status" => 1],
    "api-02" => ["cpu" => 92, "ram" => 78, "status" => 1],
    "db-prod" => ["cpu" => 70, "ram" => 95, "status" => 1],
    "web-01" => ["cpu" => 30, "ram" => 40, "status" => 1],
    "web-02" => ["cpu" => 55, "ram" => 65, "status" => 0],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => 1]
];

$total_score = 0;      // Types primitifs, p60
$total_online = 0;
$best_score = -1;
$best_server = "";

foreach ($serveurs as $nom => &$serveur) {   // Boucle foreach, p69

    $cpu = $serveur["cpu"];
    $ram = $serveur["ram"];

    $score = 100 - (($cpu + $ram) / 2);

    $serveur["score"] = $score;

    if ($serveur["status"] == 0) {         // Les conditions, p67
        $etat = "ATTENTION";
    } elseif ($cpu > 85 || $ram > 90) {
        $etat = "CRITIQUE";
    } elseif ($score >= 50) {
        $etat = "OK";
    } else {
        $etat = "ATTENTION";
    }

    $serveur["etat"] = $etat;

    $total_score += $score;

    if ($serveur["status"] == 1) {
        $total_online++;

        if ($score > $best_score) {
            $best_score = $score;
            $best_server = $nom;
        }
    }
}

unset($serveur);

$moy_score = $total_score / count($serveurs);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>

<body>

<table id="table1" border="1">

    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php foreach ($serveurs as $nom => $serveur): ?>

        <?php
        if ($serveur["status"] == 0) {
            $couleur = "rgb(200,200,200)";
        } elseif ($serveur["etat"] == "CRITIQUE") {
            $couleur = "rgb(255,180,180)";
        } elseif ($serveur["score"] >= 50) {
            $couleur = "rgb(180,255,180)";
        } else {
            $couleur = "rgb(255,220,150)";
        }
        ?>

        <tr class="row" style="background-color: <?= $couleur ?>;">

            <td class="serveur"><?= $nom ?></td>
            <td class="cpu"><?= $serveur["cpu"] ?></td>
            <td class="ram"><?= $serveur["ram"] ?></td>

            <td class="status">
                <?= $serveur["status"] == 1 ? "online" : "offline" ?>
            </td>

            <td class="score"><?= $serveur["score"] ?></td>
            <td class="etat"><?= $serveur["etat"] ?></td>

        </tr>

    <?php endforeach; ?>

</table>

<h3>Résumé</h3>

<p>
    Serveurs online :
    <span id="total_online_servers"><?= $total_online ?></span>
</p>

<p>
    Score moyen :
    <span id="moy_scores"><?= $moy_score ?></span>
</p>

<p>
    Meilleur serveur :
    <span id="best_serv">
        <?= $best_server ?> (<?= $best_score ?>)
    </span>
</p>

</body>
</html>
