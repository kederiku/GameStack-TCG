import assert from 'node:assert/strict';
import { test } from 'node:test';
import { createElement } from 'react';
import { renderToStaticMarkup } from 'react-dom/server';
import { createSsrTestServer } from './ssr-server.ts';

void test('field feedback connects the input to its persistent hint and error', async (context) => {
    const server = await createSsrTestServer(context);
    try {
        const { FormField } = await server.ssrLoadModule(
            '/resources/js/components/form-field.tsx',
        );
        const { Input } = await server.ssrLoadModule(
            '/resources/js/components/ui/input.tsx',
        );
        const render = (error?: string) =>
            renderToStaticMarkup(
                createElement(FormField, {
                    id: 'email',
                    error,
                    hint: 'Use your account email',
                    children: createElement(Input, {
                        id: 'email',
                        name: 'email',
                        required: true,
                    }),
                }),
            );
        const invalid = render('Check this email');
        assert.match(invalid, /aria-invalid="true"/);
        assert.match(invalid, /aria-describedby="email-hint email-error"/);
        assert.match(invalid, /id="email-error"/);
        assert.match(invalid, /role="alert"/);
        assert.match(invalid, /id="email-hint"/);
        const valid = render();
        assert.match(valid, /aria-describedby="email-hint"/);
        assert.doesNotMatch(valid, /email-error|role="alert"/);
    } finally {
        await server.close();
    }
});

void test('password instructions reflect the server passwordrules string', async (context) => {
    const server = await createSsrTestServer(context);
    try {
        const { passwordRequirements } = await server.ssrLoadModule(
            '/resources/js/lib/password-requirements.ts',
        );
        assert.deepEqual(
            passwordRequirements(
                'minlength: 12; required: lower; required: upper; required: digit; required: special;',
            ),
            {
                minLength: 12,
                required: ['lower', 'upper', 'digit', 'special'],
            },
        );
        assert.deepEqual(passwordRequirements('minlength: 8;'), {
            minLength: 8,
            required: [],
        });
        assert.deepEqual(passwordRequirements(undefined), {
            minLength: null,
            required: [],
        });
    } finally {
        await server.close();
    }
});
