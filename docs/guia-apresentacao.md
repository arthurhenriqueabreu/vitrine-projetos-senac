# Guia de apresentação — primeira versão

**Autoria: Arthur Henrique Abreu e Matheus Fonte.**

## Abertura (30 segundos)

“Nosso projeto é uma vitrine digital dos trabalhos acadêmicos do Senac. A ideia é reunir os projetos e seus materiais em um catálogo que qualquer visitante consiga consultar, pesquisando por título ou autor e filtrando por área e edição. A equipe autorizada usa um painel para cadastrar, editar e publicar os trabalhos. Assim, preservamos o histórico das mostras e damos visibilidade à produção dos alunos.”

## Demonstração (cerca de cinco minutos)

1. **Início:** identidade Senac, objetivo, total de publicados, áreas e destaques. O destaque é uma seleção; o total inclui também publicados sem destaque.
2. **Projetos:** pesquise “Matheus”, selecione uma área e uma edição. Mostre também uma busca sem resultados e a opção de limpar filtros.
3. **Detalhes:** apresente título, autores, professor responsável, curso, unidade curricular, instituição, localização, resumo e palavras-chave. Imagens, PDFs, vídeos e links aparecem quando cadastrados; o projeto demonstrativo pode estar sem materiais.
4. **Modo mostra:** exibição voltada à apresentação dos projetos, com navegação entre eles.
5. **Administração:** mostre o login. Se tiver as credenciais locais, entre e apresente os cadastros e o formulário de trabalho. Demonstre alterações usando um rascunho de teste; não altere o projeto principal durante a apresentação.
6. **Estados:** rascunho fica em preparação; publicado aparece ao visitante; arquivado sai da consulta pública. O administrador pode gerenciar cadastros e excluir; o editor trabalha nos projetos, sem permissão de exclusão.

## Como foi feito

- **HTML:** estrutura das páginas e formulários.
- **CSS:** identidade visual, cores Senac, organização e adaptação a telas menores. O painel também utiliza Bootstrap 5.
- **JavaScript:** tema claro/escuro, modo mostra e animação da capa com Three.js. A capa tem uma alternativa SVG caso o recurso 3D não esteja disponível.
- **PHP:** recebe as requisições, valida campos, verifica a sessão e as permissões, consulta o banco e monta as páginas.
- **PDO:** camada usada pelo PHP para executar consultas parametrizadas no MySQL.
- **MySQL:** guarda os projetos, usuários, autores, orientadores, instituições, áreas, subáreas, edições, palavras-chave e registros dos materiais.

Um projeto possui uma edição, uma área, uma instituição e um professor responsável. As tabelas de associação permitem vários autores e palavras-chave por trabalho. Nesta versão, curso e unidade curricular são campos do trabalho.

Ao pesquisar, o navegador envia os filtros ao PHP. O PHP consulta somente projetos publicados e devolve a página com os resultados. Ao salvar um trabalho, verifica autenticação, permissão, token de formulário e regras dos campos; depois grava os dados e suas relações em uma transação.

## Organização do código

| Pasta | Função |
|---|---|
| `public/` | Páginas acessíveis pelo navegador e arquivos visuais |
| `src/` | Conexão, funções, validações, painel e processamento de imagens |
| `database/` | Estrutura do banco e dados de demonstração |
| `storage/` | Arquivos enviados, fora da pasta pública |
| `tests/` | Testes unitários, HTTP e navegador |
| `docs/` | Requisitos, revisão e instruções |
| `.github/workflows/` | Validação automática com MySQL real |

## Regras e segurança para explicar

O cadastro exige título, resumo, curso, unidade curricular e vínculos obrigatórios. Permite de um a cinco autores, um professor responsável e até três orientadores colaboradores. Senhas usam hash; consultas usam parâmetros; o HTML é escapado; formulários de alteração exigem token CSRF. Os uploads são limitados e verificados por tipo, e as imagens são otimizadas. Esses mecanismos reduzem riscos; não equivalem a uma auditoria de segurança completa.

## O que já foi verificado e o que falta

A execução 47939752352 do repositório `vitrine-projetos-senac` aprovou 13 testes unitários, cenários HTTP CA01–CA11, proteções CSRF/permissão, páginas em Chromium, Firefox e WebKit nos tamanhos 390×844, 768×1024 e 1440×900, verificações básicas de acessibilidade e uma restauração de backup comparando a quantidade de trabalhos. A restauração não comprova equivalência de todos os dados.

Os testes dessa versão não são os 134 testes do repositório anterior. O teste de área atual verifica uma área vazia; isso não comprova sozinho todas as combinações de filtros. Os testes de navegador cobrem páginas públicas e formulário de login; não comprovam todos os formulários administrativos nem um celular físico. Uploads e exclusões ainda precisam de demonstração específica.

Antes da entrega definitiva: publicar no servidor do Senac com HTTPS, substituir o professor demonstrativo pelo responsável real, completar materiais reais e ampliar a cobertura dos fluxos administrativos. Não diga que o sistema está integralmente homologado.

## Perguntas comuns

**Por que MySQL?** Era obrigatório no enunciado e permite relacionar trabalhos, autores e edições com integridade referencial.

**Qual é a diferença entre PHP e JavaScript?** O PHP executa no servidor e acessa o banco; o JavaScript executa no navegador e controla as interações da interface.

**Onde ficam os dados?** No MySQL; os arquivos enviados ficam no servidor. A preferência de tema é uma configuração do navegador.

**Já está em produção?** É uma primeira versão funcional para demonstração local, validada também em ambiente automatizado. A implantação institucional é uma etapa pendente.
