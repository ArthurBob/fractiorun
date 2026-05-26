<main class="seance-page">
  <h1><?= htmlspecialchars($seance['titre']) ?></h1>
  <div class="seance-layout">
    <div class="seance-infos">
      <div class="seance-row">
        <span>Distance de course :</span>
        <span><?= $seance['distance_course'] ?>m</span>
      </div>
      <div class="seance-row">
        <span>Récupération :</span>
        <span><?= $seance['recuperation'] ?>s</span>
      </div>
      <div class="seance-row">
        <span>Allure (% de VMA) :</span>
        <span><?= $allureCible ?> s/km</span>
      </div>
      <div class="seance-row">
        <span>Répétition :</span>
        <span><?= $seance['cycle'] ?></span>
      </div>
    </div>
    <?php if ($seance['photo_url']) : ?>
    <div class="athlete-bloc">
      <img src="<?= htmlspecialchars($seance['photo_url']) ?>"
           alt="<?= htmlspecialchars($seance['nom']) ?>" class="athlete-photo">
      <p class="athlete-name">
        <?= htmlspecialchars($seance['prenom'].' '.$seance['nom']) ?>
      </p>
    </div>
    <?php endif; ?>
  </div>
</main>
