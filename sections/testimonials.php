<?php $testimonials = loadData('testimonials.json'); ?>

<section class="testimonials">
    <div class="container">
        <?php foreach ($testimonials as $t): ?>
            <div class="testimonial-card fade-in">
                
                <p><?= $t['text']; ?></p>

                <div class="testimonial-user">
                    <img 
                        src="<?= $t['image']; ?>" 
                        alt="<?= $t['name']; ?>" 
                        loading="lazy"
                    > 
                    <!-- <img src="assets/images/testi.png"> -->
                    <div class="testimonial-user-info">
                        <h4><?= $t['name']; ?></h4>
                        <span><?= $t['role']; ?></span>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</section>
