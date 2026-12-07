# Plano de aceitação

| Critério | Procedimento | Esperado |
|---|---|---|
| CA01 | Abrir início | Identificação e objetivo |
| CA02 | Abrir vitrine | Somente publicados |
| CA03 | Selecionar área | Projetos da área |
| CA04 | Pesquisar título | Correspondências |
| CA05 | Pesquisar Matheus | Trabalhos do autor |
| CA06 | Abrir projeto | Dados e materiais |
| CA07 | Abrir admin sem sessão | Formulário de login e nenhuma função de gestão |
| CA08 | Cadastrar projeto válido | Registro persistido |
| CA09 | Editar título | Alteração persistida |
| CA10 | Alterar para rascunho | Projeto indisponível publicamente, inclusive URL direta |
| CA11 | Cadastrar edição | Disponível no cadastro e filtro |
| CA12 | Abrir em smartphone | Layout adaptável |

Os testes de integração acima ainda precisam ser executados. A validação unitária não substitui testes com MySQL e navegador. Verificar também permissões do editor, CSRF, limites de upload, acessibilidade, desempenho e restauração de backup.
