<style>
.plan-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
    text-align: center;
    font-size: 16px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    cursor: pointer;
}
.plan-card a {
    text-decoration: none;
    color: #1A1A1A;
    font-weight: bold;
    font-family: system-ui, sans-serif;
}
.plan-card:hover {
    background: #F5F5F5;
}
h1 {
    text-align: center;
    margin-bottom: 40px;
    color: #ffffff;
    font-family: system-ui, sans-serif;
    font-size: 2rem;
}
</style>

<div style="padding: 20px 100px;">
    <h1>Plan hebdomadaire</h1>

    <?php if ($seance_reco) : ?>
        <?php $i = 1; ?>
        <?php foreach ($seance_reco as $seance) : ?>
            <div class="plan-card">
                <a href="index.php?page=seance&id=<?php echo $seance['seance_id']; ?>">
                    Séance <?php echo $i; ?> : <?php echo $seance['cycle']; ?> × <?php echo $seance['distance_course']; ?>m
                </a>
            </div>
            <?php $i++; ?>
        <?php endforeach; ?>

    <?php else : ?>
        <!-- Aucune séance trouvée pour ce profil -->
        <p style="color:#ffffff; text-align:center; font-family:system-ui, sans-serif; font-size:18px;">
            Aucune séance disponible pour votre profil. Modifiez vos paramètres dans la page Profil.
        </p>
    <?php endif; ?>

</div>