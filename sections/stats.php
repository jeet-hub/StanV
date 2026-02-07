<?php $stats = loadData('stats.json'); ?>

<section class="stats">
    <div class="container stats-grid">
        <?php foreach($stats as $stat): ?>
            <div class="stat">
                <h2 class="stats-num"><?= $stat['number'] ?></h2>
                <p><?= $stat['label'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
