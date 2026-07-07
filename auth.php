<?php
require_once 'connexion.php';

$erreur = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $erreur = 'Email et mot de passe sont obligatoires';
    } else {
        $stmt = mysqli_prepare($connexion, "SELECT * FROM utilisateurs WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $utilisateur = mysqli_fetch_assoc($result);

        if ($utilisateur && password_verify($password, $utilisateur['mot_de_passe'])) {
            session_start();
            $_SESSION['utilisateur'] = [
                'id'     => $utilisateur['utilisateur_id'],
                'nom'    => $utilisateur['nom'],
                'prenom' => $utilisateur['prenoms'],
                'email'  => $utilisateur['email'],
                'role'   => $utilisateur['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $erreur = 'Email ou mot de passe incorrect';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - HOPITAL</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-sm" style="width: 100%; max-width: 420px;">
        <div class="card-body p-4">
            <h4 class="card-title mb-1">Connexion</h4>
            <p class="text-muted mb-4">Accédez à votre espace</p>

            <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($erreur): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($erreur); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Se connecter</button>
                <p class="text-center text-muted mb-0">
                    Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
                </p>
            </form>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
