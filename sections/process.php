<?php $process = loadData('process.json'); ?>

<section class="process-section">
    <div class="container">

        <h2 class="section-heading">
            Simple Process<span style="color:#F15A24">. </span>
                <br>
            Powerful Results<span style="color:#F15A24">. </span>
            
        </h2>

        <div class="process-grid">
            <?php foreach ($process['steps'] as $step): ?>
                <div class="process-card fade-in">

                    <div class="step-number">
                        <?= $step['number']; ?>
                        <hr style="border: 1px solid #a5a5a5; margin-left: 10px;">
                    </div>

                    <h3><?= $step['title']; ?></h3>

                    <p><?= $step['description']; ?></p>

                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
