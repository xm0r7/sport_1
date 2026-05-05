// @ts-check
import { test, expect } from '@playwright/test';

test('admin can access members page', async ({ page }) => {
  await page.goto('/login');

  await page.locator('input[name="email"]').fill('admin@example.com');
  await page.locator('input[name="password"]').fill('Admin@12345');

  await page.locator('button[type="submit"]').click();

  await expect(page).toHaveURL(/admin\/dashboard/);

  await page.goto('/admin/members');

  await expect(page).toHaveURL(/admin\/members/);
  await expect(page.locator('body')).toContainText(/Members|الأعضاء|Members Management|إدارة الأعضاء/i);
});