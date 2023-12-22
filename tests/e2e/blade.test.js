// End-to-end checks for the Blade app (V2).
// Usage: BLADE_URL=http://127.0.0.1:8000 ADMIN_PASSWORD=admin node blade.test.js
const path = require('path');
const { chromium } = require('playwright');
const base = process.env.BLADE_URL || 'http://127.0.0.1:8000';
const adminPassword = process.env.ADMIN_PASSWORD || 'admin';
const photo = (n) => path.join(__dirname, 'fixtures', `photo${n}.jpg`);
const ok = (c, m) => { console.log((c ? 'PASS ' : 'FAIL ') + m); if (!c) process.exitCode = 1; };
(async () => {
  const b = await chromium.launch();
  const u = Date.now() % 100000;
  // 1. register
  let ctx = await b.newContext(); let p = await ctx.newPage();
  await p.goto(base + '/');
  await p.fill('#username', 'tester' + u); await p.fill('#first_name', 'Test'); await p.fill('#last_name', 'User');
  await p.fill('#email', `t${u}@ex.com`); await p.fill('#password', 'secret123'); await p.fill('#password_confirmation', 'secret123');
  await p.fill('#phone', '07' + String(u).padStart(8, '0')); await p.selectOption('#gender', 'Femme');
  await p.click('button:has-text("S\'inscrire")'); await p.waitForLoadState();
  ok(p.url().endsWith('/announcements') && (await p.content()).includes('tester' + u), 'register logs in and lands on listing');
  // 2. create ad with 2 pictures
  await p.goto(base + '/announcements/create');
  await p.fill('#title', 'Vélo de course ' + u); await p.selectOption('#category', { index: 1 }); await p.selectOption('#city', { index: 1 });
  await p.fill('#description', 'Vélo en très bon état'); await p.fill('#price', '1200');
  await p.setInputFiles('#picture_1', photo(1)); await p.setInputFiles('#picture_2', photo(2));
  await p.click('button:has-text("Publier")'); await p.waitForLoadState();
  ok(p.url().includes('myannouncement') && (await p.content()).includes('Vélo de course ' + u), 'member creates ad, sees it in Mes annonces');
  ok((await p.content()).includes('En attente'), 'member ad is pending');
  const editHref = await p.getAttribute(`tr:has-text("Vélo de course ${u}") a:has-text("Modifier")`, 'href');
  const adId = editHref.match(/announcements\/(\d+)/)[1];
  // pending not public
  let anon = await (await b.newContext()).newPage();
  let r = await anon.goto(base + '/announcements/' + adId); ok(r.status() === 404, 'pending ad hidden from public');
  // 3. member cannot edit others' ad (ad 1 = admin)
  r = await p.goto(base + '/announcements/1/edit'); ok(r.status() === 403, 'member cannot edit another member\'s ad');
  r = await p.goto(base + '/users'); ok(r.status() === 403, 'member cannot open admin pages');
  // 4. admin validates
  let actx = await b.newContext(); let a = await actx.newPage();
  await a.goto(base + '/'); await a.fill('#login-username', 'admin@example.com'); await a.fill('#login-password', adminPassword); await a.click('button:has-text("Connexion")'); await a.waitForLoadState();
  ok((await a.content()).includes("Panneau d'administration"), 'admin logs in with email');
  await a.goto(base + '/announcement/validate');
  await a.click(`tr:has-text("Vélo de course ${u}") button:has-text("Valider")`); await a.waitForLoadState();
  r = await anon.goto(base + '/announcements/' + adId); ok(r.status() === 200, 'validated ad is public');
  const imgs = await anon.$$eval('.qa-gallery-thumbs img', els => els.map(e => e.naturalWidth));
  ok(imgs.length === 2 && imgs.every(w => w > 0), 'both uploaded pictures load on the ad page');
  // 5. search + filter
  await anon.goto(base + '/announcements?search=' + encodeURIComponent('vélo de COURSE ' + u));
  ok((await anon.content()).includes('Vélo de course ' + u), 'search is case-insensitive');
  await anon.goto(base + '/announcements?max_price=1000&search=' + u);
  ok(!(await anon.content()).includes('Vélo de course ' + u), 'max price filter excludes the ad');
  await anon.goto(base + '/announcements?sort=price;drop&order=asc'); ok((await anon.title()).includes('Toutes'), 'bad sort param does not crash');
  for (const g of ['immobilier','multimedia','maison','vehicules','emploi','objects']) {
    r = await anon.goto(base + '/announcements/' + g); ok(r.status() === 200, 'category page ' + g);
  }
  await anon.goto(base + '/announcements/multimedia'); ok(!(await anon.content()).includes('Aucune annonce trouvée'), 'multimedia page shows ads');
  // 6. owner edits -> back to pending; deletes
  await p.goto(base + '/announcements/' + adId + '/edit'); await p.fill('#price', '1100'); await p.click('button:has-text("Enregistrer")'); await p.waitForLoadState();
  ok((await p.content()).includes('1 100 DH'), 'owner edits price');
  p.on('dialog', d => d.accept());
  await p.click(`tr:has-text("Vélo de course ${u}") button:has-text("Supprimer")`); await p.waitForLoadState();
  ok(!(await p.content()).includes('Vélo de course ' + u), 'owner deletes ad');
  // 7. admin pages
  for (const path of ['/users', '/city', '/category', '/announcements/delete', '/city/create', '/category/create', '/category/1/edit', '/city/1/edit']) {
    r = await a.goto(base + path); ok(r.status() === 200, 'admin page ' + path);
  }
  a.on('dialog', d => d.accept());
  await a.goto(base + '/city'); await a.click('tr:has-text("Casablanca") button:has-text("Supprimer")'); await a.waitForLoadState();
  ok((await a.content()).includes('contient des annonces'), 'cannot delete city with ads');
  await a.goto(base + '/users'); await a.click(`tr:has-text("tester${u}") button:has-text("Supprimer")`); await a.waitForLoadState();
  ok(!(await a.content()).includes('tester' + u), 'admin deletes a member');
  // 8. wrong login
  let g = await (await b.newContext()).newPage(); await g.goto(base + '/');
  await g.fill('#login-username', 'nobody'); await g.fill('#login-password', 'x'); await g.click('button:has-text("Connexion")'); await g.waitForLoadState();
  ok((await g.content()).includes('Identifiants incorrects'), 'wrong login shows error');
  r = await g.goto(base + '/announcements/create'); ok(g.url().endsWith('/'), 'guest creating ad is sent to login');
  await b.close();
})();
