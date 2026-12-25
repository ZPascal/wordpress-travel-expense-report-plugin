const { test, expect } = require('@playwright/test');
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '../..');
const formHtml = execFileSync('php', [path.join(__dirname, 'render-form.php')], { encoding: 'utf8' });
// Test the built (minified) script, as the plugin enqueues it by default.
const script = fs.readFileSync(path.join(root, 'assets/js/travel-expense-report-localized.min.js'), 'utf8');

const css = fs.readFileSync(path.join(root, 'assets/css/travel-expense-report.min.css'), 'utf8');

const page_html = `<!doctype html><html><head><meta charset="utf-8"><style>${css}</style>
<meta name="viewport" content="width=device-width, initial-scale=1"></head><body>${formHtml}
<script>var terData={ajaxUrl:'/wp-admin/admin-ajax.php',nonce:'OLD',labels:{},rates:{km:0.3,passenger:0.01}};</script>
<script>${script}</script></body></html>`;

const field = (body, name) => {
  const m = new RegExp('name="' + name + '"\\r?\\n\\r?\\n([^\\r\\n]*)').exec(body);
  return m ? m[1] : undefined;
};

// Mocks admin-ajax: an expired nonce ("OLD") is rejected the way WordPress does ("-1", 403).
async function setup(page) {
  const sent = [];
  const state = { nonceRefreshes: 0 };
  await page.route('**/*', async (route) => {
    const url = route.request().url();
    if (url.endsWith('/page')) return route.fulfill({ contentType: 'text/html', body: page_html });
    if (url.includes('admin-ajax')) {
      const body = route.request().postData() || '';
      if (field(body, 'action') === 'ter_get_nonce') {
        state.nonceRefreshes++;
        return route.fulfill({ contentType: 'application/json', body: JSON.stringify({ success: true, data: { nonce: 'NEW' } }) });
      }
      if (field(body, 'nonce') !== 'NEW') return route.fulfill({ status: 403, body: '-1' });
      sent.push(body);
      // Stray output before the JSON payload must not break the client.
      return route.fulfill({ contentType: 'text/html', body: '<br><b>Notice</b>: stray output\n' + JSON.stringify({ success: true, data: 'Email sent successfully!' }) });
    }
    return route.fulfill({ body: '' });
  });
  await page.goto('http://form.test/page');
  return { sent, state };
}

async function addTrip(page) {
  await page.locator('#addKilometerRow').click();
  const visible = page.locator('#ter_tr_kilometer .km_input:visible, #ter_trip_cards .km_input:visible').first();
  await visible.fill('10');
}

test('sends the report: normalizes IBAN, keeps typed text, survives expired nonce and stray output', async ({ page }) => {
  const errors = [];
  page.on('pageerror', (e) => errors.push(String(e)));
  const { sent, state } = await setup(page);

  await page.locator('#ter_firstname').fill('Max');
  await page.locator('#ter_lastname').fill('Muster');
  await page.locator('#ter_iban').click();
  await page.locator('#ter_iban').fill('de89 3704 0044 0532 0130 00');
  await page.locator('#ter_firstname').click();
  await page.locator('#ter_iban').click(); // re-focusing must not wipe typed text
  await expect(page.locator('#ter_iban')).toHaveValue('de89 3704 0044 0532 0130 00');
  await page.locator('#ter_event').fill('Camp');
  await page.locator('#ter_cost_center').fill('1234');
  await addTrip(page);

  await page.locator('#sendEmail').click();
  await expect(page.locator('#email_message')).toContainText('Email sent successfully!');

  expect(state.nonceRefreshes).toBe(1);
  expect(sent).toHaveLength(1);
  expect(field(sent[0], 'iban')).toBe('DE89370400440532013000');
  expect(field(sent[0], 'donate')).toBe('0');
  // The untouched placeholder address must not be sent as a customer copy recipient.
  expect(field(sent[0], 'customer_email')).toBe('');
  expect(errors).toEqual([]);
});

test('donation mode hides bank details and submits without IBAN', async ({ page }) => {
  const { sent } = await setup(page);

  await page.locator('#ter_firstname').fill('Max');
  await page.locator('#ter_lastname').fill('Muster');
  await page.locator('#ter_event').fill('Camp');
  await page.locator('#ter_cost_center').fill('1234');
  await addTrip(page);

  await expect(page.locator('#ter_iban')).toBeVisible();
  await page.locator('#ter_donate').check();
  await expect(page.locator('#ter_iban')).toBeHidden();

  await page.locator('#sendEmail').click();
  await expect(page.locator('#email_message')).toContainText('Email sent successfully!');

  expect(sent).toHaveLength(1);
  expect(field(sent[0], 'donate')).toBe('1');
  expect(field(sent[0], 'iban')).toBe('');
  expect(field(sent[0], 'bic')).toBe('');

  // Unchecking brings the bank details back.
  await page.locator('#ter_donate').uncheck();
  await expect(page.locator('#ter_iban')).toBeVisible();
});

test('without donation an IBAN is required', async ({ page }) => {
  const { sent } = await setup(page);
  await page.locator('#ter_firstname').fill('Max');
  await page.locator('#ter_lastname').fill('Muster');
  await page.locator('#ter_event').fill('Camp');
  await page.locator('#ter_cost_center').fill('1234');
  await page.locator('#ter_iban').fill('');
  await addTrip(page);

  await page.locator('#sendEmail').click();
  await expect(page.locator('#email_message')).toContainText(/required/i);
  expect(sent).toHaveLength(0);
});

test('cost center is required', async ({ page }) => {
  const { sent } = await setup(page);
  await page.locator('#ter_firstname').fill('Max');
  await page.locator('#ter_lastname').fill('Muster');
  await page.locator('#ter_iban').fill('DE89370400440532013000');
  await page.locator('#ter_event').fill('Camp');
  await addTrip(page);

  await page.locator('#sendEmail').click();
  await expect(page.locator('#email_message')).toContainText(/required/i);
  expect(sent).toHaveLength(0);
});

test('donation mode removes the IBAN requirement', async ({ page }) => {
  await setup(page);
  await expect(page.locator('#ter_iban')).toHaveAttribute('required', '');
  await page.locator('#ter_donate').check();
  await expect(page.locator('#ter_iban')).not.toHaveAttribute('required');
  await page.locator('#ter_donate').uncheck();
  await expect(page.locator('#ter_iban')).toHaveAttribute('required', '');
});

test('cost center list link is rendered only when configured', async ({ page }) => {
  const withUrl = execFileSync('php', [path.join(__dirname, 'render-form.php')], {
    encoding: 'utf8',
    env: { ...process.env, TER_COST_CENTER_LIST_URL: 'https://example.org/kst.pdf' },
  });
  await page.setContent(withUrl);
  await expect(page.locator('a.ter-cost-center-link[href="https://example.org/kst.pdf"][target="_blank"]')).toHaveCount(1);

  await page.setContent(formHtml);
  await expect(page.locator('a.ter-cost-center-link')).toHaveCount(0);
});
