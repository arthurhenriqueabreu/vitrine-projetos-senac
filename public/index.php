<?php
require __DIR__.'/../src/bootstrap.php';

function gallery_url(array $params = []): string {
    return 'index.php?'.http_build_query(['p'=>'vitrine'] + $params);
}
function project_url(array $project, bool $tour = false): string {
    return 'index.php?'.http_build_query(['p'=>'detalhe', 'id'=>(int)$project['id']] + ($tour ? ['modo'=>'mostra'] : []));
}

try {
    $p = $_GET['p'] ?? 'home';
    $base = ' FROM trabalhos t JOIN instituicoes i ON i.id=t.instituicao_id JOIN areas a ON a.id=t.area_id JOIN edicoes ed ON ed.id=t.edicao_id JOIN orientadores o ON o.id=t.responsavel_id LEFT JOIN subareas sa ON sa.id=t.subarea_id ';
    $select = 'SELECT t.*,i.nome instituicao,i.localizacao,a.nome area,ed.nome edicao,o.nome responsavel,sa.nome subarea';
    if ($p === 'detalhe') {
        $t = rows($select.$base." WHERE t.id=? AND t.status='publicado'", [(int)($_GET['id'] ?? 0)])[0] ?? null;
        if (!$t) {
            http_response_code(404);
            shell_start('Não encontrado', 'gallery');
            echo '<section class="empty-state"><h1>Projeto não encontrado</h1><a href="index.php?p=vitrine">Voltar à vitrine</a></section>';
            shell_end(); exit;
        }
        $authors = rows('SELECT a.nome FROM autores a JOIN trabalho_autores ta ON a.id=ta.autor_id WHERE ta.trabalho_id=?', [$t['id']]);
        $collab = rows('SELECT o.nome FROM orientadores o JOIN trabalho_orientadores x ON o.id=x.orientador_id WHERE x.trabalho_id=?', [$t['id']]);
        $words = rows('SELECT p.nome FROM palavras_chave p JOIN trabalho_palavras x ON p.id=x.palavra_id WHERE x.trabalho_id=?', [$t['id']]);
        $files = rows('SELECT * FROM arquivos WHERE trabalho_id=?', [$t['id']]);
        $tour = ($_GET['modo'] ?? '') === 'mostra';
        if ($tour) {
            $sequence = rows("SELECT id,titulo FROM trabalhos WHERE status='publicado' ORDER BY destaque DESC, id DESC");
            $position = array_search((string)$t['id'], array_map('strval',array_column($sequence,'id')), true);
            $position = $position === false ? 0 : $position;
            $prev = $sequence[$position - 1] ?? null;
            $next = $sequence[$position + 1] ?? null;
        }
        shell_start($t['titulo'], 'gallery');
        ?>
        <div class="page-tools">
            <a href="<?=e($tour ? project_url($t) : gallery_url())?>"><?= $tour ? '← Sair do modo mostra' : '← Voltar à vitrine' ?></a>
            <?php if (!$tour): ?><a href="<?=e(project_url($t,true))?>">Apresentar projeto ↗</a><?php endif; ?>
        </div>
        <article class="project-detail <?= $tour ? 'is-tour' : '' ?>">
            <header class="project-masthead">
                <div class="kicker"><span></span><?= $tour ? 'Modo mostra' : 'Ficha do projeto' ?> <b>·</b> <?=e($t['area'])?></div>
                <h1><?=e($t['titulo'])?></h1>
                <p><?=e($t['edicao'])?> <b>·</b> <?=e($t['instituicao'])?></p>
            </header>
            <?php if ($tour): ?>
            <nav class="tour-nav" aria-label="Percurso da mostra">
                <?php if ($prev): ?><a rel="prev" href="<?=e(project_url($prev,true))?>">← Anterior</a><?php else: ?><span></span><?php endif; ?>
                <span>Projeto <?=$position+1?> de <?=count($sequence)?></span>
                <?php if ($next): ?><a rel="next" href="<?=e(project_url($next,true))?>">Próximo →</a><?php else: ?><a href="<?=e(gallery_url())?>">Ver catálogo →</a><?php endif; ?>
            </nav>
            <?php endif; ?>
            <div class="detail-body">
                <div class="detail-copy">
                    <h2>Resumo</h2><p><?=nl2br(e($t['resumo']))?></p>
                    <?php if ($words): ?><ul class="tag-list" aria-label="Palavras-chave"><?php foreach ($words as $word): ?><li><?=e($word['nome'])?></li><?php endforeach; ?></ul><?php endif; ?>
                    <h2>Materiais</h2>
                    <?php if (!$files): ?><p class="muted">Nenhum material complementar publicado.</p><?php endif; ?>
                    <?php foreach ($files as $f): $url=in_array($f['tipo'],['imagem','pdf'],true)?'material.php?id='.(int)$f['id']:$f['local']; ?>
                        <?php if ($f['tipo']==='imagem'): ?><figure><img loading="lazy" src="<?=e($url)?>" alt="<?=e($f['titulo'])?>" width="640"><figcaption><?=e($f['titulo'])?></figcaption></figure>
                        <?php else: ?><p><a class="resource" href="<?=e($url)?>" rel="noopener noreferrer"><?=e($f['titulo'])?> <span><?=e($f['tipo'])?> ↗</span></a></p><?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <aside class="detail-meta" aria-label="Dados do projeto">
                    <dl>
                        <dt>Autores</dt><dd><?=e(implode(', ',array_column($authors,'nome')))?></dd>
                        <dt>Professor responsável</dt><dd><?=e($t['responsavel'])?></dd>
                        <?php if ($collab): ?><dt>Colaboradores</dt><dd><?=e(implode(', ',array_column($collab,'nome')))?></dd><?php endif; ?>
                        <dt>Curso</dt><dd><?=e($t['curso'])?></dd>
                        <dt>Unidade curricular</dt><dd><?=e($t['uc'])?></dd>
                        <?php if ($t['subarea']): ?><dt>Subárea</dt><dd><?=e($t['subarea'])?></dd><?php endif; ?>
                        <dt>Localização</dt><dd><?=e($t['localizacao'])?></dd>
                    </dl>
                </aside>
            </div>
        </article>
        <?php if ($tour): ?><script src="mostra.js" defer></script><?php endif;
        shell_end(); exit;
    }

    $home = $p === 'home';
    $edicoes = rows('SELECT * FROM edicoes ORDER BY ano DESC');
    $edition = (int)($_GET['edicao'] ?? 0);
    $area = (int)($_GET['area'] ?? 0);
    $query = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
    $areas = rows("SELECT a.*, (SELECT COUNT(*) FROM trabalhos t WHERE t.area_id=a.id AND t.status='publicado'".($edition?' AND t.edicao_id=?':'').") total FROM areas a ORDER BY a.nome", $edition ? [$edition] : []);
    [$where,$params] = public_filter($_GET);
    $projects = rows($select.$base.' WHERE '.$where.($home ? ' AND t.destaque=1' : '').' ORDER BY t.id DESC', $params);
    $publishedTotal = $home ? (int)rows("SELECT COUNT(*) total FROM trabalhos WHERE status='publicado'")[0]['total'] : 0;
    $first = $home ? (rows("SELECT id FROM trabalhos WHERE status='publicado' ORDER BY destaque DESC,id DESC LIMIT 1")[0] ?? null) : null;
    shell_start($home ? 'Início' : 'Projetos', $home ? 'home' : 'gallery');
    if ($home): ?>
        <section class="cover"><div class="site-frame cover-inner">
            <div class="cover-copy">
                <p class="kicker"><span></span> Mostra acadêmica</p>
                <h1>Ideias em<br><em>exposição.</em></h1>
                <p class="cover-desc">Projetos dos alunos do Senac Joinville, da primeira ideia ao resultado.</p>
                <p id="published-total" data-count="<?=$publishedTotal?>"><?=$publishedTotal?> <?=$publishedTotal === 1 ? 'projeto publicado' : 'projetos publicados'?> na vitrine.</p>
                <div class="cover-actions">
                    <a class="action primary" href="<?=e(gallery_url())?>">Explorar projetos <span aria-hidden="true">↗</span></a>
                    <?php if ($first): ?><a class="action secondary" href="<?=e(project_url($first,true))?>">Entrar no modo mostra <span aria-hidden="true">→</span></a><?php endif; ?>
                </div>
            </div>
            <div class="cover-art">
                <svg aria-hidden="true" viewBox="0 0 530 470" fill="none" focusable="false">
                    <defs>
                        <pattern id="mesh" width="22" height="22" patternUnits="userSpaceOnUse"><path d="M22 0H0V22" stroke="#7fc5ff" opacity=".18"/></pattern>
                        <linearGradient id="plane" x1="64" y1="100" x2="475" y2="390" gradientUnits="userSpaceOnUse"><stop stop-color="#276bb3"/><stop offset="1" stop-color="#052650"/></linearGradient>
                    </defs>
                    <path d="M18 24h481v415H18z" fill="url(#mesh)"/>
                    <path d="M36 379 483 121M37 280 482 23M119 439 505 216" stroke="#95ceff" stroke-dasharray="4 9" opacity=".38"/>
                    <circle cx="276" cy="237" r="188" stroke="#82bfff" opacity=".42"/>
                    <circle cx="276" cy="237" r="147" stroke="#82bfff" opacity=".26"/>
                    <g class="art-float">
                        <path d="M101 251 308 130l153 86-205 122Z" fill="#031939" stroke="#5198dc"/>
                        <path d="M101 251v38l155 88v-39Zm155 87v39l205-122v-39Z" fill="#08264c" stroke="#5198dc"/>
                        <path d="M101 205 308 84l153 86-205 122Z" fill="url(#plane)" stroke="#9ed2ff"/>
                        <path d="M101 205v27l155 88v-28Zm155 87v28l205-122v-28Z" fill="#0f3d73" stroke="#77baff"/>
                        <path d="M141 210 311 109l112 63-168 101Z" stroke="#9dd5ff" opacity=".45"/>
                        <path d="m172 214 167-97m-126 121 164-98m-126 119 163-96M187 178l110 64m-64-90 109 61m-65-87 111 61" stroke="#9dd5ff" opacity=".34"/>
                        <path d="m195 191 90-52 71 40-90 52Z" fill="#ffaf5e" stroke="#ffd7a8"/>
                        <path d="M195 191v25l71 40v-25Z" fill="#ed802b"/><path d="M266 231v25l90-52v-25Z" fill="#9f460c"/>
                        <path d="m230 191 63-18-25 37-8-14Z" fill="#08264c"/>
                        <circle cx="308" cy="84" r="5" fill="#ffb267"/><circle cx="461" cy="170" r="5" fill="#ffb267"/><circle cx="101" cy="205" r="5" fill="#ffb267"/>
                    </g>
                    <path d="M33 59v-16h16m423 0h16v16M33 404v16h16m423 0h16v-16" stroke="#b1d9ff" stroke-width="2"/>
                </svg>
            </div>
        </div></section>
        <script type="module" src="capa-3d.js?v=3"></script>
    <?php else: ?>
        <section class="gallery-intro">

            <h1>Vitrine de projetos</h1>
            <p>Descubra trabalhos por edição, área ou palavra-chave.</p>
        </section>
        <form class="filter-panel" method="get">
            <input type="hidden" name="p" value="vitrine"><input type="hidden" name="area" value="<?=$area?>">
            <div><label for="q">Pesquisar</label><input class="form-control" id="q" name="q" value="<?=e($query)?>" placeholder="Título, autor, curso ou palavra-chave"></div>
            <div><label for="edicao">Edição</label><select id="edicao" class="form-select" name="edicao"><option value="0">Todas as edições</option><?php foreach ($edicoes as $ed): ?><option value="<?=(int)$ed['id']?>" <?=$edition==(int)$ed['id']?'selected':''?>><?=e($ed['nome'])?></option><?php endforeach; ?></select></div>
            <button class="action primary">Pesquisar <span aria-hidden="true">↗</span></button>
        </form>
    <?php endif; ?>
    <section class="exhibit <?=$home ? 'site-frame' : ''?>">
        <?php if ($home): ?><div class="section-label"><h2>Explore por área</h2></div><?php endif; ?>
        <nav class="area-rail" aria-label="Áreas do conhecimento">
            <a <?=!$home && $area===0?'aria-current="page"':''?> href="<?=e(gallery_url(['edicao'=>$edition,'q'=>$query]))?>">Todas as áreas</a>
            <?php foreach ($areas as $a): ?><a <?=!$home && $area===(int)$a['id']?'aria-current="page"':''?> href="<?=e(gallery_url(['area'=>$a['id'],'edicao'=>$edition,'q'=>$query]))?>"><?=e($a['nome'])?> <span><?=(int)$a['total']?></span></a><?php endforeach; ?>
        </nav>
        <div class="section-label results-label">
            <div><h2><?=$home?'Em destaque':'Resultados'?></h2></div>
            <?php if (!$home && ($area || $edition || $query!=='')): ?><a href="<?=e(gallery_url())?>">Limpar filtros ↗</a><?php else: ?><p><?=count($projects)?> <?=count($projects)===1?'projeto':'projetos'?></p><?php endif; ?>
        </div>
        <?php if (!$projects): ?><div class="empty-state"><p><?= $home ? 'Ainda não há projetos em destaque.' : 'Nenhum trabalho encontrado.' ?></p><a href="<?=e(gallery_url())?>">Ver todos os projetos ↗</a></div><?php endif; ?>
        <div class="project-grid">
            <?php foreach ($projects as $t): ?>
            <article class="exhibit-card">
                <div class="ticket" aria-hidden="true"><svg viewBox="0 0 100 50" fill="none"><path d="M1 39h20L61 6h38M10 46h19L69 13h30M40 46l38-31h21" stroke="currentColor"/><circle cx="61" cy="6" r="4" fill="#ffac61"/></svg></div>
                <div class="card-copy">
                    <p class="kicker"><?=e($t['area'])?> <b>·</b> <?=e($t['edicao'])?></p>
                    <h3><?=e($t['titulo'])?></h3>
                    <p class="card-summary"><?=e($t['resumo'])?></p>
                    <div class="card-bottom"><span><?=e($t['curso'])?></span><a href="<?=e(project_url($t))?>">Ver projeto <span aria-hidden="true">↗</span></a></div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php shell_end();
} catch (Throwable $x) {
    error_log($x->getMessage()); http_response_code(500);
    echo 'Não foi possível carregar a vitrine. Verifique a configuração do servidor.';
}
