USE vitrine_recuperacao;
INSERT INTO edicoes(nome,ano) VALUES ('Mostra Acadêmica 2026',2026),('Mostra Acadêmica 2025',2025);
INSERT INTO areas(nome) VALUES ('Tecnologia'),('Gestão'),('Design');
INSERT INTO instituicoes(nome,localizacao) VALUES ('Faculdade Senac Joinville','Joinville, SC');
INSERT INTO autores(nome) VALUES ('Arthur Henrique Abreu'),('Matheus Fonte');
INSERT INTO orientadores(nome) VALUES ('Professor demonstrativo');
INSERT INTO trabalhos(titulo,resumo,curso,uc,area_id,instituicao_id,edicao_id,responsavel_id,status,destaque) VALUES ('Vitrine Digital de Projetos Acadêmicos','Projeto demonstrativo de organização e divulgação de trabalhos acadêmicos.','Análise e Desenvolvimento de Sistemas','Full Stack',1,1,1,1,'publicado',1);
INSERT INTO trabalho_autores VALUES (1,1),(1,2);
