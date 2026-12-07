from playwright.sync_api import sync_playwright
import time
with sync_playwright() as p:
    browser=p.chromium.launch()
    page=browser.new_page(viewport={"width":390,"height":844})
    for path in ["index.php","index.php?p=vitrine","index.php?p=detalhe&id=1","admin.php"]:
        start=time.monotonic()
        response=page.goto("http://127.0.0.1:8000/"+path,wait_until="domcontentloaded")
        elapsed=time.monotonic()-start
        assert response.status==200
        assert elapsed<10, (path,elapsed)
        assert page.locator("html").get_attribute("lang")=="pt-BR"
        assert page.locator("main").count()==1
        assert page.locator("img:not([alt])").count()==0
        assert page.locator("a.skip").count()==1
        page.keyboard.press("Tab")
        assert page.evaluate("document.activeElement.classList.contains('skip')")
        assert page.evaluate("""Array.from(document.querySelectorAll('input:not([type=hidden]),textarea,select')).every(el=>el.labels && el.labels.length>0)"""),path
        print("OK acessibilidade basica e carregamento local:",path,round(elapsed,3),"s")
    browser.close()
