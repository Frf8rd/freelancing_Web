<section class="page">
    <h1>Administrare</h1>
    <p>Bun venit, <?= e($_SESSION['utilizator'] ?? '') ?>.</p>
</section>
<section class="content-panel">
    <div class="service-list">
        <article><h3><a href="index.php?page=admin_requests">Solicitări</a></h3><p>Aprobare și respingere.</p></article>
        <article><h3><a href="index.php?page=admin_categories">Categorii</a></h3><p>Adăugare și modificare.</p></article>
        <article><h3><a href="index.php?page=admin_items">Elemente</a></h3><p>Adăugare, modificare, activare, ștergere.</p></article>
        <article><h3><a href="index.php?page=admin_reports">Rapoarte</a></h3><p>Statistici și export CSV.</p></article>
    </div>
</section>
