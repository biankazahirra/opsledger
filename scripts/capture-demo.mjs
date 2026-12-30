import { chromium } from 'playwright';
import { mkdir } from 'node:fs/promises';

const base = 'http://127.0.0.1:8000';
const password = process.env.ADMIN_INITIAL_PASSWORD;
if (!password) throw new Error('ADMIN_INITIAL_PASSWORD must be set for the disposable demo database.');

await mkdir('demo-screenshots', { recursive: true });
const browser = await chromium.launch({ headless: true });
try {
    const page = await browser.newPage({ viewport: { width: 1440, height: 1050 }, deviceScaleFactor: 1 });
    await page.goto(base + '/login', { waitUntil: 'networkidle' });
    await page.locator('#username').fill('admin');
    await page.locator('#password').fill(password);
    await Promise.all([
        page.waitForURL(base + '/'),
        page.getByRole('button', { name: 'Masuk' }).click(),
    ]);
    for (const [file, path, expected] of [
        ['dashboard', '/', 'Selamat datang, Demo Administrator'],
        ['purchase-requests', '/purchase-requests', 'Pengadaan perangkat kerja (Contoh)'],
        ['contract', '/contracts/1', 'PO/DEMO/001'],
        ['lhstp', '/lhstp/1', 'LHSTP/DEMO/001'],
    ]) {
        const response = await page.goto(base + path, { waitUntil: 'networkidle' });
        if (!response?.ok()) throw new Error('Unable to render ' + path);
        await page.getByText(expected, { exact: false }).first().waitFor();
        await page.evaluate(() => document.fonts.ready);
        await page.screenshot({ path: 'demo-screenshots/' + file + '.jpg', type: 'jpeg', quality: 82, fullPage: false });
    }
} finally {
    await browser.close();
}
