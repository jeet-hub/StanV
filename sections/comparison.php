<?php $comparison = loadData('comparison.json'); ?>

<section class="comparison-section">
    <div class="container">

        <h2 class="section-title">
            <?= $comparison['title']; ?>
        </h2>

        <div class="comparison-table">

            <div class="comparison-header">
                <div></div>
                <div><?= $comparison['columns'][0]; ?></div>
                <div><?= $comparison['columns'][1]; ?></div>
            </div>

            <?php foreach ($comparison['features'] as $row): ?>
                <div class="comparison-row fade-in">

                    <div class="feature-label">
                        <?= $row['label']; ?>
                    </div>

                    <div class="feature-icon">
                        <?= $row['stan'] ? '<span class="check"><i class="fa-solid fa-circle-check"></i></span>' : '<span class="cross">✕</span>'; ?>
                    </div>

                    <div class="feature-icon">
                        <?= $row['fatjoe'] ? '<span class="check"><i class="fa-solid fa-circle-check"></i></span>' : '<span class="cross">✕</span>'; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>

    </div>
</section>
