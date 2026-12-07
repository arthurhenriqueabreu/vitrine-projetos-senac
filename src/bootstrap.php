<?php
declare(strict_types=1);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
ini_set('session.use_strict_mode','1');
ini_set('display_errors','0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
session_start();
function db(): PDO { static $db; return $db ??= new PDO(getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=vitrine_recuperacao;charset=utf8mb4',getenv('DB_USER') ?: 'root',getenv('DB_PASS') ?: '',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
function rows(string $sql,array $p=[]): array {$s=db()->prepare($sql);$s->execute($p);return $s->fetchAll();}
function run(string $sql,array $p=[]): void {$s=db()->prepare($sql);$s->execute($p);}
function e($v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function csrf(): string {return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function token(): void {echo '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function check_csrf(): void {if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Solicitação inválida.');}}
function logged(): bool {if(!isset($_SESSION['user']))return false;$u=rows('SELECT id,nome,email,perfil FROM usuarios WHERE id=?',[$_SESSION['user']['id']])[0]??null;if(!$u){unset($_SESSION['user']);return false;}$_SESSION['user']=$u;return true;}
function admin(): bool {return ($_SESSION['user']['perfil']??'')==='admin';}
function redirect(string $url): never {header('Location: '.$url);exit;}
function ids($v): array {return array_values(array_unique(array_filter(array_map('intval',(array)$v),fn($i)=>$i>0)));}
function validate_project(array $p): void {foreach(['titulo','resumo','curso','uc'] as $k)if(trim((string)($p[$k]??''))==='')throw new DomainException('Preencha todos os campos obrigatórios.');foreach(['area_id','instituicao_id','edicao_id','responsavel_id'] as $k)if((int)($p[$k]??0)<1)throw new DomainException('Selecione os relacionamentos obrigatórios.');$a=ids($p['autores']??[]);$o=ids($p['orientadores']??[]);if(count($a)<1||count($a)>5||count($o)>3||in_array((int)$p['responsavel_id'],$o,true))throw new DomainException('Informe de 1 a 5 autores e até 3 colaboradores distintos do responsável.');if(!in_array($p['status']??'', ['rascunho','publicado','arquivado'],true))throw new DomainException('Situação inválida.');}
function public_filter(array $p): array {$w=["t.status='publicado'"];$v=[];foreach(['area'=>'area_id','edicao'=>'edicao_id'] as $k=>$col)if((int)($p[$k]??0)>0){$w[]="t.$col=?";$v[]=(int)$p[$k];}if(is_string($p['q']??null)&&trim($p['q'])!==''){$q='%'.trim($p['q']).'%';$w[]='(t.titulo LIKE ? OR i.nome LIKE ? OR t.curso LIKE ? OR CAST(ed.ano AS CHAR) LIKE ? OR EXISTS(SELECT 1 FROM trabalho_autores ta JOIN autores a ON a.id=ta.autor_id WHERE ta.trabalho_id=t.id AND a.nome LIKE ?) OR EXISTS(SELECT 1 FROM trabalho_palavras tp JOIN palavras_chave pc ON pc.id=tp.palavra_id WHERE tp.trabalho_id=t.id AND pc.nome LIKE ?))';$v=array_merge($v,array_fill(0,6,$q));}return [implode(' AND ',$w),$v];}
function shell_start(string $title): void { ?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?> | Vitrine Senac</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"><link rel="stylesheet" href="style.css"></head><body><a class="skip" href="#conteudo">Ir ao conteúdo</a><header><nav class="container navwrap"><a class="brand" href="index.php">VITRINE<span> / SENAC</span></a><div><a href="index.php">Início</a><a href="index.php?p=vitrine">Projetos</a><a href="admin.php">Administração</a></div></nav></header><main class="container py-5" id="conteudo"><?php }
function shell_end(): void {echo '</main><footer class="container py-4">Faculdade Senac Joinville · Projeto acadêmico · Arthur Henrique Abreu e Matheus Fonte</footer></body></html>';}
