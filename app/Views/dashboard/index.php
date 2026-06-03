<section class="page-head">
    <h1>Gestion de proyectos</h1>
    <div class="actions">
        <a class="button" href="<?= BASE_URL ?>clientes/nuevo">Nuevo cliente</a>
        <a class="button" href="<?= BASE_URL ?>proyectos/nuevo"> Nuevo proyecto</a>
    </div>

</section>

<section class="stats">
    <article>
        <strong><?= (int) $clientsCount ?></strong>
        <span>Clientes registrados</span>
    </article>
    <article>
        <strong><?= (int) $projectsCount ?></strong>
        <span>Proyectos activos</span>
    </article>
</section>

<section class="reports">
    <h2>Reportes PDF</h2>
    <a href="<?= BASE_URL ?>reportes/clientes">Descargar clientes</a>
    <a href="<?= BASE_URL ?>reportes/proyectos">Descargar proyectos</a>
</section>