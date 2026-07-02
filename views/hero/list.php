
<div class="hero-header">
    <h1>Superhelden page</h1>
    <form>
        <label>
            Zoeken:
            <input type="text" name="search" value="<?= $search?> ">
        </label>
        <input type="submit" value="Zoeken">
    </form>
</div>
<div class="hero-grid">
    <?php foreach($list as $hero) : ?>
        <a href="/heros/<?= $hero->id ?>" class="hero-card">
            <img src="images/<?= $hero->image ?>" alt="<?= $hero->name ?>">
            <div class="hero-info">
                <h2><?= $hero->name ?> </h2>
            </div>
        </a>
    <?php endforeach ?>
</div>
<div>
    <?php if ($totalPages > 1): ?>
    <nav class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
               class="<?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </nav>
<?php endif; ?>
</div>