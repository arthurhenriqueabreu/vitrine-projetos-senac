# Engenharia de software

## Arquitetura
Apresentação: HTML, Bootstrap e CSS. Aplicação: PHP, validação e sessões. Dados: MySQL via PDO. Materiais em storage fora da raiz pública.

## Casos de uso
```mermaid
flowchart LR
 V[Visitante] --> A[Pesquisar e filtrar projetos]
 V --> B[Consultar detalhes e materiais]
 E[Editor] --> C[Autenticar]
 E --> D[Cadastrar, editar e publicar trabalhos]
 AD[Administrador] --> C
 AD --> D
 AD --> F[Excluir trabalhos e gerenciar cadastros]
```
## Modelo de dados
```mermaid
erDiagram
 AREAS ||--o{ TRABALHOS : classifica
 AREAS ||--o{ SUBAREAS : possui
 SUBAREAS o|--o{ TRABALHOS : detalha
 EDICOES ||--o{ TRABALHOS : agrupa
 INSTITUICOES ||--o{ TRABALHOS : apresenta
 ORIENTADORES ||--o{ TRABALHOS : responde
 TRABALHOS ||--o{ TRABALHO_AUTORES : possui
 AUTORES ||--o{ TRABALHO_AUTORES : participa
 TRABALHOS ||--o{ TRABALHO_ORIENTADORES : possui
 ORIENTADORES ||--o{ TRABALHO_ORIENTADORES : colabora
 TRABALHOS ||--o{ TRABALHO_PALAVRAS : possui
 PALAVRAS_CHAVE ||--o{ TRABALHO_PALAVRAS : identifica
 TRABALHOS ||--o{ ARQUIVOS : contém
 USUARIOS {
 int id PK
 string email
 string perfil
 }
```
## Rastreabilidade inicial
RF01–07: início, navegação e destaques. RF08–18: listagem, filtros, pesquisa e contagens. RF19–30: detalhes e materiais. RF31–42: autenticação, CRUD, catálogos e indicadores. RF43–47: cadastro e filtro de edição. RN01–14: schema, validação de projetos e consultas públicas. RNF01–05,07–08,13,15,17: interface, sessões, hash, PDO, validações e documentação. RNF06,09–12,14,16,18: exigem configuração, procedimentos e validação adicional; não considerados concluídos. Otimização automática de imagens e testes em navegadores ainda não implementados. O formulário de pesquisa funciona por submissão; não requer JavaScript para o fluxo principal.
