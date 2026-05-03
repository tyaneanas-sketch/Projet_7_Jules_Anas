<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dragon Ball Legends</title>
    <link rel="icon" type="image/webp" href="Icône_onglet_page_principale.webp" >
    <link rel="stylesheet" href="Style_page_premier_personnage.css">
    <link href="https://fonts.googleapis.com/css2?family=Bangers&display=swap" rel="stylesheet">
</head>
<body>
    <?php
    // 1. On vérifie si les champs existent et ne sont pas vides
    if (!empty($_GET['pseudo']) && !empty($_GET['age']) && !empty($_GET['mail']) && !empty($_GET['espece'])) {

        $pseudo = htmlspecialchars($_GET['pseudo']);
        $age_brut = $_GET['age']; // On garde la version brute pour tester le "e"
        $age = intval($age_brut);
        $mail = htmlspecialchars($_GET['mail']);
        $espece = htmlspecialchars($_GET['espece']);

        // --- VERIFICATIONS ---
        $erreur = false;
        $message_erreur = "";

        // A. Vérification du pseudo (ne doit pas CONTENIR de mots interdits)
        $pseudos_interdits = ["banane", "tarte", "frite", "fraise"];
        foreach ($pseudos_interdits as $mot) {
            if (str_contains(strtolower($pseudo), $mot)) { // strtolower pour ignorer Majuscules/Minuscules
                $erreur = true;
                $message_erreur = "Le pseudo contient un mot interdit ($mot).";
                break;
            }
        }

        // B. Vérification de l'âge (7 à 100 ans exclus + pas de 'e')
        if (!$erreur) {
            if ($age <= 7 || $age >= 100 || str_contains(strtolower($age_brut), 'e')) {
                $erreur = true;
                $message_erreur = "Âge non valide (doit être entre 7 et 100 ans, sans lettre 'e').";
            }
        }

        // --- TRAITEMENT ---
        if (!$erreur) {
            // ... (ton code de sauvegarde JSON actuel)
            $data = ["pseudo" => $pseudo, "age" => $age, "mail" => $mail, "espece" => $espece];
            file_put_contents('commandes.json', json_encode($data) . "\n", FILE_APPEND);

            echo "<h2 id='Titre-bravo'>Bravo $pseudo !</h2>";
            echo "<p>Votre premier personnage de type <strong>$espece</strong> est en cours de chargement...</p>";
            // Ajoute ici tes affichages de persos
            
        } else {
            // S'il y a une erreur : on utilise une méthode "propre" pour l'alerte
            echo "<script type='text/javascript'>
                alert(\"" . addslashes($message_erreur) . "\");
                window.location.replace('Code_page_questionnaire.html');
            </script>";
            exit(); // On arrête le script ici pour forcer la redirection
        }

    } else {
        echo "<script type='text/javascript'>
            alert('Veuillez remplir tous les champs correctement.');
            window.location.replace('Code_page_questionnaire.html');
        </script>";
        exit();
    }
    ?>
</body>
</html>