
<?= $this->extend('layout/main') ?>

<?= $this->section('conteudo') ?>

<section class="contact-hero">

    <span class="eyebrow">VAMOS CONVERSAR?</span>

    <h1>
        Entre em <span>contato.</span>
    </h1>

    <p><?= esc($conteudo['Texto'] ?? 'contatos') ?></p>

</section>

<section class="contact-layout">

    <div class="contact-info">

        <span class="eyebrow">INFORMAÇÕES</span>

        <h2>Vamos construir algo juntos.</h2>

        <p>
            Estou sempre interessado em aprender, colaborar
            e participar de projetos interessantes.
            Você pode entrar em contato pelos canais abaixo.
        </p>

        <div class="contact-items">

            <div class="contact-item">
                <div class="contact-icon">@</div>
                <div>
                    <strong>filipe.pereira.santos06@gmail.com</strong>
                    <span>Entre em contato por e-mail</span>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">⌘</div>
                <div>
                    <strong>GitHub</strong>
                    <a href="https://github.com/pereiralp"
                       target="_blank"
                       rel="noopener noreferrer">
                        github.com/pereiralp
                    </a>
                </div>
            </div>

            

        </div>
    </div>

    <div class="contact-card">

        <span class="eyebrow">FALE COMIGO</span>

        <h2>Tem um projeto em mente?</h2>

        <p>
            Me envie uma mensagem pelo GitHub ou entre
            em contato para conversarmos.
        </p>

        <a href="https://github.com/pereiralp"
           target="_blank"
           rel="noopener noreferrer"
           class="btn-primary contact-button">
            Acessar meu GitHub
            <span aria-hidden="true">→</span>
        </a>

        <div class="contact-card-footer">
            <span class="status-dot"></span>
            Aberto a oportunidades e colaborações
        </div>

    </div>

</section>

<?= $this->endSection() ?>
