# Implantação e operação — Senac Joinville

## Antes da publicação
- Confirmar nome do professor responsável e substituir os dados demonstrativos.
- Solicitar endereço, acesso autorizado, versão do PHP, extensões PDO MySQL, GD/WebP e fileinfo, nome do banco e usuário restrito.
- Usar a pasta public como DocumentRoot; manter src, database e storage fora da raiz pública.
- Configurar DB_DSN, DB_USER e DB_PASS no ambiente, sem versionar credenciais.
- Importar schema.sql em banco vazio autorizado e seed.sql apenas se forem desejados dados demonstrativos.
- Criar administrador com senha individual forte, nunca usar a conta de CI.
- Ativar HTTPS, display_errors=Off, logs protegidos e limite de upload compatível.
- Testar login, publicação, busca, materiais, acesso direto a rascunhos, edição e smartphone.

## Backup e restauração
Com credenciais configuradas em arquivo protegido do cliente MySQL:
```sh
mysqldump --single-transaction --databases vitrine_recuperacao > backup.sql
tar -czf materiais.tar.gz storage/
```
Guardar cópias cifradas fora da raiz pública, com acesso restrito, e definir periodicidade com a instituição.
Restaurar primeiro em ambiente isolado; nunca sobrescrever produção sem autorização e backup prévio.
O CI pode testar dump/restore em banco descartável. Isso não comprova a rotina operacional do Senac.

## Privacidade
Publicar somente informações acadêmicas autorizadas. Não incluir CPF, telefone, endereço pessoal ou e-mails particulares nos trabalhos. A instituição deve definir base legal, aviso de privacidade, prazos de retenção, canal de atendimento e permissões. Revisar imagens e PDFs antes de publicar. A conformidade LGPD depende também dos procedimentos institucionais.

## Pendências de produção
HTTPS, configuração real, rotina de backups, política institucional e teste de aceitação em produção dependem do servidor autorizado. A publicação está prevista para a semana de 14/12/2026.
