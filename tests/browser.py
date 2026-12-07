from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    for engine in [p.chromium,p.firefox,p.webkit]:
        browser=engine.launch()
        for width,height in [(390,844),(768,1024),(1440,900)]:
            page=browser.new_page(viewport={"width":width,"height":height})
            for path in ["index.php","index.php?p=vitrine","index.php?p=detalhe&id=1","admin.php"]:
                response=page.goto("http://127.0.0.1:8000/"+path)
                assert response.status==200, path
                assert page.locator("h1").count()==1, path
                assert page.evaluate("document.documentElement.scrollWidth <= window.innerWidth+1"), (engine.name,width,path)
                assert page.locator('meta[name=viewport]').count()==1
            page.close()
            print("OK CA12",engine.name,width)
        browser.close()
