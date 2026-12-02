import type { LocalizedText, PrintedSnapshot } from '@/types/cards';

export function printedCardText(
    snapshot: PrintedSnapshot | null | undefined,
    field: 'name' | 'subtitle',
    locale: string,
    primaryLanguage?: string,
): LocalizedText | null {
    const observation = snapshot?.fields[field];
    if (observation?.status !== 'known' || !Array.isArray(observation.value)) {
        return null;
    }
    const texts = observation.value.filter(
        (item): item is { language: string | null; text: string } =>
            'text' in item && item.text.trim().length > 0,
    );
    const selected =
        texts.find((item) => item.language === locale) ??
        texts.find((item) => item.language === primaryLanguage) ??
        texts[0];
    return selected
        ? {
              value: selected.text,
              language: selected.language,
              fallback:
                  selected.language !== null && selected.language !== locale,
          }
        : null;
}
