<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Kassafit</title>
    <link rel="stylesheet" href="authentification.css">
</head>

<body>
    <?php
        try {
            $bdd = new PDO('mysql:host=localhost;dbname=veteshop', 'root', '');
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
        $req = $bdd->prepare('INSERT INTO utilisateurs (username, password) VALUES (:username, :password)');
        $req->execute(array(
            'username' => $_POST['username'],
            // password default sert a hasher le mot de passe pour la sécurité, il est important de ne pas stocker les mots de passe en clair dans la base de données. Cela permet de protéger les informations sensibles des utilisateurs en cas de fuite de données.
            // password hash sert à sécuriser le mot de passe en le transformant en une chaîne de caractères illisible, ce qui rend plus difficile pour un attaquant de récupérer le mot de passe original.
            // password default et password hash sont deux fonctions de sécurité différentes, mais elles sont souvent utilisées ensemble pour protéger les mots de passe des utilisateurs.
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT) 
        ));
     ?>
    <header class="entete">
        <a href="Acceuil.html" class="logo">Kassafit</a>
        <nav>
            <ul class="menu">
                <li><a href="Acceuil.html">Accueil</a></li>
                <li>Catégories</li> 
                <li><a href="sets.html">Sets</a></li>
                <li><a href="tops.html">Tops</a></li>
                <li><a href="bottoms.html">Bottoms</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <article class="carte">
                <h1>Connexion</h1>

                <form id="connexion" method="post" action="cible.php">
                    <div class="champ">
                        <label for="username">Nom d'utilisateur</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="champ">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="options">
                        <label><input type="checkbox" name="souvenir"> Se souvenir de moi</label>
                        <a href="#">Mot de passe oublié ?</a>
                    </div>

                    <button type="submit">Se connecter</button>
                    <p id="erreur"></p>

                    <p class="inscription">Pas encore de compte ? <a href="Creation_de_compte.html">Créer un compte</a></p>
                </form>
            </article>
        </section>
    </main>

    <footer class="pied"></footer>

    <script src="connexion.js"></script>
</body>
</html>