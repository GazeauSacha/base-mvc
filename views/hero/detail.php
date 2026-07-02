<div class="hero-details">
    <img class="hero-image" src="../images/<?= $hero->image ?>" alt="<?= $hero->name ?>">
    <div class="hero-details-info">
        <div class="hero-details-header">
            <h2> <?= $hero->name ?> </h2>
            <div class="hero-details-subinfo">
                <p> <?= $hero->alias ?> </p>
                <p> <?= $hero->universe ?> </p>
            </div>
        </div>
        <p> <?= $hero->powers ?> </p>
        <p> <?= $hero->short_desc ?> </p>
        <p> <?= $hero->long_desc ?> </p>
    </div>
</div>

<div class="hero-reviews">
    <h2>Reviews</h2>

    <?php if (!empty($reviews)): ?>
    <ul>
        <?php foreach ($reviews as $review): ?>
        <li>
            <strong>User <?= htmlspecialchars($review->user_id) ?>:</strong> 
            <?= htmlspecialchars($review->review) ?> 
            (⭐ <?= $review->rating ?>/5)
        </li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <p>Geen reviews voor deze held.</p>
    <?php endif; ?>
</div>