// @ts-check
import { test, expect } from '@playwright/test';

test('login page opens successfully', async ({ page }) => {
  await page.goto('/login');

  await expect(page).toHaveURL(/login/);
  await expect(page.locator('input[name="email"]')).toBeVisible();
  await expect(page.locator('input[name="password"]')).toBeVisible();
});