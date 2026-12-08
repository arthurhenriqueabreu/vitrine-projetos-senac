import urllib.request as u
import urllib.parse as p
import urllib.error
import http.cookiejar
import re

BASE = "http://127.0.0.1:8000/"
def client():
    return u.build_opener(u.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def get(c, path, data=None):
    try:
        with c.open(BASE+path, None if data is None else p.urlencode(data, doseq=True).encode()) as res:
            return res.status, res.read().decode()
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode()
def csrf(body):
    return re.search(r'name="csrf" value="([^"]+)"',body).group(1)
def check(name, condition):
    assert condition, name
    print("OK:",name)
c=client()
check("CA01", "Faculdade Senac Joinville" in get(c,"index.php")[1])
check("CA02", "Vitrine Digital de Projetos Acad" in get(c,"index.php?p=vitrine")[1])
check("CA03", "Nenhum trabalho encontrado" in get(c,"index.php?p=vitrine&area=2")[1])
check("CA04", "Ver projeto" in get(c,"index.php?p=vitrine&q=Vitrine+Digital")[1])
check("CA05", "Ver projeto" in get(c,"index.php?p=vitrine&q=Matheus")[1])
check("CA06", "Arthur Henrique Abreu" in get(c,"index.php?p=detalhe&id=1")[1])
body=get(c,"admin.php")[1]
check("CA07", "Entrar" in body and "Novo trabalho" not in body)
check("CSRF",get(c,"admin.php",{"action":"delete","id":1})[0]==403)
status,body=get(c,"admin.php",{"action":"login","csrf":csrf(body),"email":"admin@example.com","senha":"TestPassword123!"})
check("Login",status==200 and "Novo trabalho" in body)
data={"action":"save","csrf":csrf(body),"id":0,"titulo":"Projeto de teste CI","resumo":"Resumo","curso":"ADS","uc":"Full Stack","area_id":1,"subarea_id":"","instituicao_id":1,"edicao_id":1,"responsavel_id":1,"status":"publicado","autores[]":[1,2]}
status,body=get(c,"admin.php",data)
check("CA08",status==200 and "Projeto de teste CI" in body and "Ver projeto" in get(c,"index.php?p=vitrine&q=Projeto+de+teste+CI")[1])
check("RF03 inclui publicado sem destaque", 'id="published-total" data-count="2"' in get(c,"index.php")[1])

data.update(id=2,titulo="Projeto editado CI",csrf=csrf(body))
status,body=get(c,"admin.php",data)
check("CA09","Ver projeto" in get(c,"index.php?p=vitrine&q=Projeto+editado+CI")[1])
data.update(status="rascunho",csrf=csrf(body))
status,body=get(c,"admin.php",data)
check("CA10",get(c,"index.php?p=detalhe&id=2")[0]==404)
check("RF03 exclui rascunho", 'id="published-total" data-count="1"' in get(c,"index.php")[1])
status,body=get(c,"admin.php",{"action":"catalog","csrf":csrf(body),"table":"edicoes","id":0,"nome":"Mostra CI","ano":2027})
check("CA11","Mostra CI" in get(c,"index.php?p=vitrine")[1])
editor=client()
body=get(editor,"admin.php")[1]
status,body=get(editor,"admin.php",{"action":"login","csrf":csrf(body),"email":"editor@example.com","senha":"TestPassword123!"})
check("Editor autenticado", "Novo trabalho" in body)
check("Editor nao exclui",get(editor,"admin.php",{"action":"delete","id":1,"csrf":csrf(body)})[0]==403)
check("Projeto preservado",get(c,"index.php?p=detalhe&id=1")[0]==200)
print("CA12 requer navegador real; nao executado neste teste HTTP.")
