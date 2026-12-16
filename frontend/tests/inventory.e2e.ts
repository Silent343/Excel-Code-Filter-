import { test, expect } from '@playwright/test'

test('validates pasted codes against the API and intersects column filters', async ({ page }) => {
  await page.goto('/')
  const rows = page.locator('tbody tr')
  await expect(rows).toHaveCount(8)
  await page.locator('textarea').fill('eq00\nEQ999')
  await page.getByRole('button', { name: 'Filtrar por códigos pegados' }).click()
  await expect(page.getByRole('alert')).toContainText('EQ999')
  await expect(rows).toHaveCount(6)
  await page.getByLabel('Filtrar por Tipo').fill('oni')
  await expect(rows).toHaveCount(2)
  await page.getByText('Limpiar filtros').click()
  await expect(rows).toHaveCount(8)
})

test('exposes Swagger and the API contract', async ({ request }) => {
  expect(await (await request.get('/docs')).text()).toContain('SwaggerUIBundle')
  const schema = await (await request.get('/openapi.json')).json()
  expect(schema.paths['/api/validar-equipos'].post).toBeDefined()
})
