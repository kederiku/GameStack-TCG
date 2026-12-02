import assert from 'node:assert/strict';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { test } from 'node:test';
import { createServer } from 'vite';
import react from '@vitejs/plugin-react';

void test('the application bootstrap is not re-imported by React Fast Refresh', async () => {
    const cacheDir = mkdtempSync(join(tmpdir(), 'gamestackr-bootstrap-'));
    const server = await createServer({
        configFile: false,
        cacheDir,
        plugins: [react()],
        server: { middlewareMode: true, ws: false },
        resolve: { alias: { '@': join(process.cwd(), 'resources/js') } },
    });
    try {
        const result = await server.transformRequest('/resources/js/app.tsx');
        assert.ok(result);
        // A refresh self-import can use a timestamp URL, executing the bootstrap
        // twice and mounting two React roots on the same DOM container.
        assert.doesNotMatch(
            result.code,
            /import\s+\*\s+as\s+__vite_react_currentExports/,
        );
    } finally {
        await server.close();
        rmSync(cacheDir, { recursive: true, force: true });
    }
});
