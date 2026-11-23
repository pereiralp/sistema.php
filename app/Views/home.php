
<?= $this->extend('layout/main') ?>

<?= $this->section('conteudo') ?>

<section class="hero">
    <div class="hero-content">

        <span class="eyebrow">
            DESENVOLVIMENTO WEB • PORTFÓLIO
        </span>

        <h1>
            Olá, eu sou
            <span><?= esc($conteudo['Titulo'] ?? 'Filipe') ?>.</span>
        </h1>

        <p class="hero-description">
         <?= nl2br(esc($conteudo['Texto'] ?? 'Bem-vindo ao meu site!')) ?>
        </p>

        <div class="hero-actions">
            <a href="<?= site_url('contato') ?>" class="btn-primary">
                Entrar em contato
                <span aria-hidden="true">→</span>
            </a>

            <a href="#sobre" class="btn-secondary">
                Conhecer mais
            </a>
        </div>

    </div>

    <div class="hero-visual">
        <div class="profile-card">
            <div class="profile-icon">&lt;/&gt;</div>
            <span class="profile-tag">DESENVOLVEDOR WEB</span>
            <h2>Construindo ideias através do código.</h2>
            <p>HTML • CSS • JavaScript • PHP</p>
        </div>
    </div>
</section>

<section class="content-section" id="sobre">

    <div class="section-heading">
        <span class="eyebrow">SOBRE MIM</span>
        <h2>Um pouco sobre minha jornada</h2>
        <p>
            Estou desenvolvendo minhas habilidades em programação,
            explorando novas tecnologias e construindo projetos
            para evoluir profissionalmente.
        </p>
    </div>

    <div class="feature-grid">

        <article class="feature-card">
            <div class="feature-icon">01</div>
            <h3>Desenvolvimento Web</h3>
            <p>
                Criação de interfaces modernas.
                
            </p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">02</div>
            <h3>Banco de Dados</h3>
            <p>
                Conhecimentos em SQL, MySQL e integração
                entre aplicações e bancos de dados.
            </p>
        </article>

        <article class="feature-card">
            <div class="feature-icon">03</div>
            <h3>Aprendizado Contínuo</h3>
            <p>
                Estudo constante de ferramentas, linguagens
                e boas práticas de desenvolvimento.
            </p>
        </article>

    </div>
</section>


<?= $this->endSection() ?>
