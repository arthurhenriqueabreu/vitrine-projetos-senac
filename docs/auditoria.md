# Auditoria de requisitos — recuperação
Arthur Henrique Abreu e Matheus Fonte.

Legenda: I = implementado e identificado em revisão de código; T = cenário automatizado aprovado na execução 47938478576; P = parcial ou pendente. I não significa teste integral concluído.

## Funcionais
| Código | Evidência | Estado |
|---|---|---|
| RF01 | Início, identificação Senac | T |
| RF02 | Objetivo da vitrine | T |
| RF03 | COUNT de publicados | I |
| RF04 | Lista de áreas | I |
| RF05 | Link Explorar vitrine | I |
| RF06 | destaque=1 | I |
| RF07 | Menu público | I |
| RF08 | Consulta pública | T |
| RF09 | Área por cartão | I |
| RF10 | Contagem por área/edição | I |
| RF11 | Filtro de área | T |
| RF12 | Pesquisa título | T |
| RF13 | Pesquisa autor | T |
| RF14 | Pesquisa instituição | I |
| RF15 | Pesquisa palavras-chave | I |
| RF16 | Filtros por GET | T |
| RF17 | Mensagem sem resultados | T |
| RF18 | Limpar filtros | I |
| RF19 | Link de detalhes | T |
| RF20 | Título | T |
| RF21 | Autores | T |
| RF22 | Responsável | I |
| RF23 | Instituição e localização | I |
| RF24 | Área e subárea | I |
| RF25 | Resumo | I |
| RF26 | Palavras-chave | I |
| RF27 | Imagens | I |
| RF28 | Links de vídeo | I |
| RF29 | PDF | I |
| RF30 | Links externos | I |
| RF31 | Sessão e login | T |
| RF32 | Cadastro | T |
| RF33 | Edição | T |
| RF34 | Exclusão por admin | I |
| RF35 | Estados | T |
| RF36 | CRUD áreas | I |
| RF37 | CRUD instituições | I |
| RF38 | CRUD autores e orientadores | I |
| RF39 | Upload imagem e PDF | I |
| RF40 | Cadastro links | I |
| RF41 | Indicadores por estado | I |
| RF42 | Gerenciar edições | T |
| RF43 | Cadastro edição | T |
| RF44 | Associação edição | T |
| RF45 | Filtro edição | I |
| RF46 | Histórico por edição | I |
| RF47 | Edição identificada | I |

## Não funcionais
| Código | Evidência | Estado |
|---|---|---|
| RNF01 | Bootstrap, media queries implícitas, teste de navegador programado | P |
| RNF02 | Paleta azul e laranja, navegação; avaliação humana pendente | P |
| RNF03 | Tipografia e contraste; avaliação visual pendente | P |
| RNF04 | Sessão, papéis e CSRF | T |
| RNF05 | password_hash e password_verify | I |
| RNF06 | HTTPS depende do servidor | P |
| RNF07 | Validação servidor | T |
| RNF08 | Modelo relacional | T |
| RNF09 | Sem benchmark com volume real | P |
| RNF10 | GD WebP, limite de dimensão | I |
| RNF11 | Alt, foco, skip link; auditoria completa pendente | P |
| RNF12 | Teste multibrowser programado | P |
| RNF13 | Erros ocultos, tratamento genérico; produção a confirmar | I |
| RNF14 | Procedimentos de backup/restauração, execução pendente | P |
| RNF15 | Código organizado e README | I |
| RNF16 | Minimização de dados; política institucional pendente | P |
| RNF17 | MySQL 8 | T |
| RNF18 | Implantação no Senac na semana de 14/12 | P |

## Regras de negócio
| Código | Evidência | Estado |
|---|---|---|
| RN01 | Curso e UC obrigatórios | I |
| RN02 | Título, resumo e autor obrigatórios | T |
| RN03 | Área obrigatória e FK | I |
| RN04 | 1–5 autores | T |
| RN05 | N:N autores | I |
| RN06 | Responsável e colaboradores | I |
| RN07 | Apenas publicados | T |
| RN08 | Arquivados excluídos das consultas | I |
| RN09 | Exclusão restrita ao admin | T |
| RN10 | PK | I |
| RN11 | Materiais 1:N | I |
| RN12 | Pesquisa restrita a publicados | T |
| RN13 | Contagem por área/edição de publicados | I |
| RN14 | Responsável obrigatório, até 3 colaboradores | T |

## Aceitação
CA01–CA11: aprovados em teste HTTP com MySQL, execução 47938478576.
CA12: teste automatizado de layout em Chromium, Firefox e WebKit preparado; resultado ainda não confirmado. Revisão visual humana pendente.

Professor responsável dos registros demonstrativos deve ser substituído pelo nome real. Dados de demonstração não são dados institucionais. Não foram realizados pentest completo, testes de carga, auditoria LGPD ou publicação de produção.
