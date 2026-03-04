<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nom = str_replace(" ", "", $_POST["nom"]);
    $email = $_POST["email"];
    $msg = $_POST["message"];

    if (!empty($nom) && !empty($email) && !empty($msg)) {

        $ligne = $nom . " | " . $email . " | " . $msg . "\n";

        file_put_contents("messages.txt", $ligne, FILE_APPEND);

        $_SESSION['success'] = "Message enregistré.";

        header("Location: index.php");
        exit();
    } else {
        echo "Veuillez remplir tous les champs.";
    }
}