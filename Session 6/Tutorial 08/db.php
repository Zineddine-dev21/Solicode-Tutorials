<?php
// Module centralisé de connexion MySQL via PDO

$host = '127.0.0.1';
$dbname = 'blog_n1';
$username = 'root';
$password = 'solicode@2026';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE, 
        PDO::ERRMODE_EXCEPTION
        );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE, 
        PDO::FETCH_ASSOC
        );

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
$sql = "
    SELECT a.*, c.libelle AS categorie_libelle, c.couleur AS categorie_couleur
    FROM articles a
    JOIN categories c ON a.categorie_id = c.id
    ORDER BY a.date_creation DESC
    LIMIT 6
";
$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();
$stmtCategories = $pdo->query("SELECT * FROM categories ORDER BY libelle ASC");
$categories = $stmtCategories->fetchAll();
