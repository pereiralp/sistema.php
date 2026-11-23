
<nav class="navbar">

    <!-- Páginas públicas -->
    <a href="<?= site_url('home') ?>"
       class="nav-link <?= url_is('home') ? 'active' : '' ?>">
        Home
    </a>

    <a href="<?= site_url('contato') ?>"
       class="nav-link <?= url_is('contato') ? 'active' : '' ?>">
        Contato
    </a>

    <?php if (auth()->loggedIn()): ?>

        <?php if (auth()->user()->inGroup('admin')): ?>

            <!-- Visível somente para administradores -->
            <a href="<?= site_url('admin') ?>"
               class="nav-link <?= url_is('admin') ? 'active' : '' ?>">
                Painel Admin
            </a>

            <a href="<?= site_url('conteudos') ?>"
               class="nav-link <?= url_is('conteudos*') ? 'active' : '' ?>">
                Conteúdos
            </a>

        <?php endif; ?>

        <!-- Logout para qualquer usuário autenticado -->
        <form action="<?= site_url('admin/sair') ?>"
              method="post"
              class="logout-form">

            <?= csrf_field() ?>

            <button type="submit" class="nav-link logout-button">
                Sair
            </button>

        </form>

    <?php else: ?>

        <a href="<?= site_url('login') ?>" class="nav-link">
            Entrar
        </a>

        <a href="<?= site_url('register') ?>" class="nav-link">
            Cadastrar
        </a>

    <?php endif; ?>

</nav>
