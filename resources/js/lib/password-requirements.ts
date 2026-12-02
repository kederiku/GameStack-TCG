const requiredKinds = ['lower', 'upper', 'digit', 'special'] as const;
export function passwordRequirements(rules?: string) {
    const min = rules?.match(/(?:^|;)\s*minlength:\s*(\d+)/)?.[1];
    const required = new Set(
        [
            ...(rules ?? '').matchAll(
                /required:\s*(lower|upper|digit|special)\b/g,
            ),
        ].map((match) => match[1]),
    );
    return {
        minLength: min ? Number(min) : null,
        required: requiredKinds.filter((kind) => required.has(kind)),
    };
}
