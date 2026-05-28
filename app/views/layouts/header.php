<head>
  <link rel="stylesheet" href="public/css/header.css">
  
</head>

<body>
  
  <nav class="nav-bar">
    <div class="nav-left">
      <a href="index.php?page=plan" class="nav-logo">
        <img src="public/assets/logo.png" alt="FractioRun" height="50">
      </a>

      <div class="nav-links">
        <a href="index.php?page=profil"class="nav-link">Profil</a>
        <a href="index.php?page=plan"class="nav-link">Plan hebdo</a>

        <?php if ($_SESSION["role"] === "admin") : ?>
        <a href="index.php?page=admin" class="nav-link">Update séance</a>
        <?php endif; ?>

      </div>
    </div>
        <form action="index.php?page=login" method="post">
          <button type="submit" name="action" value="Logout" class="btn btn-primary">
            Se déconnecter <i class="fa-solid fa-right-from-bracket"></i>
          </button>
        </form>
  </nav>