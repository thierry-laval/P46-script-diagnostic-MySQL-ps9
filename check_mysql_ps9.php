<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Paramètres MySQL de Prestashop 9
$db_host = '127.0.0.1';
$db_port = ''; // vide = port par défaut
$db_name = 'VOS PARAMÈTRES';
$db_user = 'VOS PARAMÈTRES';
$db_pass = 'VOS PARAMÈTRES';

// Connexion MySQL
$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port ?: 3306);

if ($mysqli->connect_errno) {
    die("Erreur de connexion MySQL : " . $mysqli->connect_error);
}

// Variables critiques pour Prestashop 9
$variables_to_check = [
    'wait_timeout' => ['min' => 300, 'description' => 'Temps d’inactivité avant déconnexion'],
    'interactive_timeout' => ['min' => 300, 'description' => 'Timeout pour sessions interactives'],
    'max_allowed_packet' => ['min' => 16777216, 'description' => 'Taille maximale des requêtes'],
    'innodb_buffer_pool_size' => ['min' => 134217728, 'description' => 'Mémoire tampon InnoDB recommandée (128M)'],
    'tmp_table_size' => ['min' => 16777216, 'description' => 'Taille maximale des tables temporaires (16M)'],
    'max_heap_table_size' => ['min' => 16777216, 'description' => 'Taille maximale des tables MEMORY (16M)']
];

$diagnostic = [];

foreach ($variables_to_check as $var => $info) {
    $result = $mysqli->query("SHOW VARIABLES LIKE '$var'");
    $row = $result->fetch_assoc();
    $value = isset($row['Value']) ? $row['Value'] : 'Non défini';

    $status = '✅ OK';
    if (is_numeric($value) && (int)$value < $info['min']) {
        $status = "⚠ Trop faible ! Minimum recommandé : {$info['min']}";
    }

    $diagnostic[$var] = [
        'value' => $value,
        'status' => $status,
        'description' => $info['description']
    ];
}

// Affichage du rapport HTML
echo "<h2>Diagnostic MySQL complet pour Prestashop 9</h2>";
echo "<table border='1' cellpadding='6' style='border-collapse: collapse;'>";
echo "<tr><th>Variable</th><th>Valeur actuelle</th><th>État</th><th>Description</th></tr>";

foreach ($diagnostic as $var => $info) {
    echo "<tr>
            <td>{$var}</td>
            <td>{$info['value']}</td>
            <td>{$info['status']}</td>
            <td>{$info['description']}</td>
          </tr>";
}

echo "</table>";

$mysqli->close();
