<?php $results = loadData('project.json'); ?>

<section class="proven-results">
    <div class="container">

        <div class="section-header">
            <h2><?= $results['sectionTitle']; ?></h2>
            <p><?= $results['sectionSubtitle']; ?></p>
        </div>

        <div class="results-grid">
            <?php foreach ($results['cases'] as $r): ?>
                <div class="result-card fade-in">

                    <!-- <span class="tag"><?= $r['tag']; ?></span> -->

                    <img 
                        src="<?= $r['image']; ?>" 
                        alt="<?= $r['title']; ?>" 
                        loading="lazy"
                    >
                    <div class="content-area">

                        <!-- LEFT -->
                        <div class="card-content">
                            <h3><?= $r['title']; ?></h3>
                            <p><?= $r['description']; ?></p>
                        </div>

                        <!-- RIGHT -->
                        <div class="metric">
                            <strong><?= $r['metric']; ?></strong>
                            <span><?= $r['metricLabel']; ?></span>
                        </div>

                    </div>

            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
