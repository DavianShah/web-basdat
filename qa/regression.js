/**
 * qa/regression.js — regresi UI Playwright untuk IPB Robotic Club.
 *
 * Menjalankan alur UI inti (login admin, CRUD divisi, lembar navigasi mobile).
 * Butuh @playwright/test atau paket playwright terpasang di lingkungan tempat skrip
 * dijalankan. Verifikasi fungsional lengkap (55 cek: 12 entitas CRUD, kasus constraint,
 * pencarian/paginasi, scope pemimpin, keamanan) dijalankan penuh oleh qa/regression.sh
 * (curl + psql) karena tidak ada runner Playwright Node di lingkungan build.
 *
 * Prasyarat: docker compose up --build -d, migrasi + seed, app di http://localhost:8000.
 */
const { chromium } = require('playwright');
const BASE = 'http://localhost:8000';

async function login(page, email, password) {
  await page.goto(BASE + '/login');
  await page.fill('input[name=email]', email);
  await page.fill('input[name=password]', password);
  await page.click('button[type=submit]');
  await page.waitForLoadState('networkidle');
}

async function flash(page) {
  return (await page.textContent('.flash').catch(() => '')) || '';
}

(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  let passed = 0;
  let failed = 0;
  const check = async (name, fn) => {
    try { await fn(); passed++; console.log('PASS  ' + name); }
    catch (e) { failed++; console.log('FAIL  ' + name + ' :: ' + e.message); }
  };

  await login(page, 'admin@robotic.club', 'admin123');

  await check('admin masuk dashboard', async () => {
    if (!page.url().includes('/dashboard')) throw new Error('URL ' + page.url());
  });

  await check('divisi create via UI', async () => {
    await page.goto(BASE + '/divisions');
    await page.click('.page-header .btn-primary');
    await page.fill('#new-division input[name=divisi_id]', 'QA1');
    await page.fill('#new-division input[name=nama]', 'QA_Divisi');
    await page.click('#new-division button[type=submit]');
    await page.waitForLoadState('networkidle');
    if (!(await flash(page)).includes('ditambahkan')) throw new Error('flash: ' + await flash(page));
  });

  await check('divisi update via UI', async () => {
    await page.click('[data-toggle="#div-edit-QA1"]');
    await page.fill('#div-edit-QA1 input[name=nama]', 'QA_Divisi_Edit');
    await page.click('#div-edit-QA1 button[type=submit]');
    await page.waitForLoadState('networkidle');
    if (!(await flash(page)).includes('diperbarui')) throw new Error('flash: ' + await flash(page));
  });

  await check('divisi delete via UI', async () => {
    page.once('dialog', (d) => d.accept());
    await page.click('form[action="/divisions/delete"] button');
    await page.waitForLoadState('networkidle');
    if (!(await flash(page)).includes('dihapus')) throw new Error('flash: ' + await flash(page));
  });

  await check('lembar mobile Lainnya buka/tutup', async () => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.click('.tabbar-more-btn');
    if (!(await page.isVisible('.more-sheet'))) throw new Error('lembar tidak tampil');
    if (!(await page.isVisible('.more-sheet-nav a[href="/reports"]'))) throw new Error('link Laporan hilang');
    await page.click('.more-sheet-backdrop');
    if (await page.isVisible('.more-sheet')) throw new Error('lembar tidak tertutup');
  });

  await check('laporan render admin', async () => {
    await page.setViewportSize({ width: 1440, height: 900 });
    await page.goto(BASE + '/reports');
    const h = await page.textContent('h1');
    if (!h.includes('Laporan')) throw new Error('judul ' + h);
  });

  await check('pemimpin: nohp tersembunyi', async () => {
    await login(page, 'pemimpin@robotic.club', 'pemimpin123');
    await page.goto(BASE + '/members');
    const body = await page.textContent('body');
    if (/0812/.test(body)) throw new Error('nohp tampil');
  });

  console.log(`\nRINGKASAN UI: PASS=${passed} FAIL=${failed}`);
  await browser.close();
  process.exit(failed === 0 ? 0 : 1);
})();
