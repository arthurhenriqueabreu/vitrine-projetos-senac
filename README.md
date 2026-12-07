# Vitrine Digital de Projetos Acadêmicos

Trabalho de recuperação de Full Stack e Engenharia de Software — Faculdade Senac Joinville.

**Integrantes:** Arthur Henrique Abreu e Matheus Fonte.

A aplicação organiza e divulga projetos acadêmicos por edição, área e instituição. Visitantes consultam os trabalhos publicados; administradores gerenciam os cadastros e editores gerenciam os trabalhos.

## Instalação
Requisitos: PHP 8.1+, extensão pdo_mysql, GD com WebP e fileinfo, MySQL 8, Apache ou servidor PHP local. A interface utiliza Bootstrap 5 por CDN e CSS próprio.

1. Importe `database/schema.sql` e `database/seed.sql` no MySQL (por exemplo, phpMyAdmin). A base é independente: `vitrine_recuperacao`.
2. Configure as variáveis `DB_DSN`, `DB_USER`, `DB_PASS` se diferentes do padrão local XAMPP (`root`, sem senha). Não utilize esse padrão em produção.
3. Crie um administrador com senha própria: `php src/create_user.php "Administrador" admin@example.com "SUA-SENHA-FORTE" admin`.
4. Na raiz execute `php -S localhost:8000 -t public` e acesse http://localhost:8000. No Apache, configure o DocumentRoot para a pasta `public` (não exponha src, database ou storage). Dê permissão de escrita em storage ao PHP.
5. Acesse Administração e utilize a conta criada. Os registros iniciais são demonstrativos, inclusive o nome do professor, que deve ser substituído pelo responsável real.

## Testes
`php tests/unit.php` executa validações isoladas. `docs/validacao.md` descreve testes de aceitação a executar no ambiente MySQL e navegador.

## Implantação
Configurar HTTPS, credenciais restritas, PHP com erros ocultos, backup periódico do MySQL e storage, restaurar em ambiente de teste. A implantação no servidor do Senac depende de acesso e autorização da instituição.

## Integração contínua
O GitHub Actions está configurado para executar lint PHP, testes unitários, inicialização do MySQL e testes HTTP de CA01 a CA11, CSRF e permissões. Consulte a aba Actions para confirmar o resultado. CA12 e os testes visuais permanecem pendentes. As credenciais do workflow são exclusivamente de um banco descartável de testes.
