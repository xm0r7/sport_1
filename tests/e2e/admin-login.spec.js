// @ts-check
import { test, expect } from '@playwright/test';

test('admin can login and access dashboard', async ({ page }) => {
  await page.goto('/login');

  await page.locator('input[name="email"]').fill('admin@example.com');
  await page.locator('input[name="password"]').fill('Admin@12345');

  await page.locator('button[type="submit"]').click();

  await expect(page).toHaveURL(/dashboard/);
  await expect(page.locator('body')).toContainText(/Dashboard|لوحة التحكم/i);
});