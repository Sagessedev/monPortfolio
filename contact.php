<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);

    // Requête SQL
    $sql = "INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$nom, $email, $sujet, $message])) {
        echo "Message envoyé avec succès.";
        // Redirection vers une page de remerciement par exemple
        // header("Location: index.html");
        header("refresh:4;url=index.html");
        // exit;
    } else {
        echo "Erreur lors de l'envoi.";
    }
} else {
    echo "Méthode non autorisée.";
}
?>
