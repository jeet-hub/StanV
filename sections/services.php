<?php 
require_once BASE_PATH . 'includes/functions.php';
$services = loadData('services.json'); 
?>

<section id="services" class="services">

 <!-- Section Header -->
        <div class="services-header">
            <div class="services-heading">
                <h2>
                    Our SEO Services That <br>
                    <span>Drive Scalable Growth</span>
                </h2>
                <p>Flexible, white-label, and built for long-term results.</p>
            </div>

            <a href="#" class="services-btn">View Full Catalog</a>
        </div>
        
    <div class="container grid">
        <?php foreach($services as $service): ?>
            <?php include BASE_PATH . 'components/service-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
