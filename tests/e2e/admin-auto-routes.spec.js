// @ts-check
import { test, expect } from '@playwright/test';
import { execSync } from 'child_process';

const adminEmail = 'admin@example.com';
const adminPassword = 'Admin@12345';

/**
 * @typedef {Object} LaravelRoute
 * @property {string} [uri]
 * @property {string} [method]
 * @property {string|string[]} [methods]
 * @property {string|null} [name]
 */

function getAdminRoutes() {
  const output = execSync('php artisan route:list --json', {
    encoding: 'utf8',
  });

  /** @type {LaravelRoute[]} */
  const routes = JSON.parse(output);

  return routes
    .filter((route) => {
      const uri = route.uri || '';

      const methods = Array.isArray(route.methods)
        ? route.methods.join('|')
        : String(route.method || route.methods || '');

      const ignoredKeywords = [
  'logout',
  'export',
  'download',
  'excel',
  'pdf',
  'csv',
  'print',
];

return (
  uri.startsWith('admin') &&
  methods.includes('GET') &&
  !uri.includes('{') &&
  !ignoredKeywords.some((keyword) => uri.toLowerCase().includes(keyword))
);
    })
    .map((route) => ({
      name: route.name || route.uri || 'Unnamed Route',
      url: '/' + route.uri,
    }));
}

test('admin can open all static admin GET routes', async ({ page }) => {
  const adminRoutes = getAdminRoutes();

  expect(adminRoutes.length, 'No admin routes found from php artisan route:list').toBeGreaterThan(0);

  await page.goto('/login');

  await page.locator('input[name="email"]').fill(adminEmail);
  await page.locator('input[name="password"]').fill(adminPassword);
  await page.locator('button[type="submit"]').click();

  await expect(page).toHaveURL(/admin\/dashboard/);

  for (const route of adminRoutes) {
    /** @type {string[]} */
    const consoleErrors = [];

    page.on('console', (msg) => {
      if (msg.type() === 'error') {
        consoleErrors.push(msg.text());
      }
    });

    const response = await page.goto(route.url);

    expect(
      response?.status(),
      `${route.url} should not return server error`
    ).toBeLessThan(500);

    await expect(page.locator('body')).not.toContainText(
      /Exception|ErrorException|SQLSTATE|Undefined variable|Undefined array key|Class .* not found|Route .* not defined|View .* not found|Attempt to read property/i
    );

    await expect(page.locator('body')).not.toContainText(
      /404|Page Not Found|Server Error/i
    );

    expect(consoleErrors, `${route.url} has console errors`).toEqual([]);
  }
});