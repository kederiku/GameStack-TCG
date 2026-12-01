import type { ReactNode } from 'react';
import { CardCost } from '@/components/cards/card-cost';
import { CardTextFallback } from '@/components/cards/card-tile';
import { Badge } from '@/components/ui/badge';
import { useLocale } from '@/hooks/use-locale';
import { dictionaries } from '@/i18n/generated/files';
import type {
    CardReferenceView,
    LocalizedText,
    PrintedFieldValue,
    PrintedObservation,
    PrintedSnapshot,
} from '@/types/cards';

export function useCardLabel() {
    const { locale } = useLocale();
    const dictionary: Readonly<Record<string, string>> = dictionaries[locale];

    return (
        group:
            | 'blocks'
            | 'fields'
            | 'objects'
            | 'reference-types'
            | 'slots'
            | 'traits',
        value: string,
    ) => {
        const key = `catalog.public-cards.${group}.${value}`;
        return Object.hasOwn(dictionary, key) ? dictionary[key] : value;
    };
}

function CardText({ text }: { text: LocalizedText }) {
    return text.value !== null ? (
        <>
            <span lang={text.language ?? undefined}>{text.value}</span>
            <CardTextFallback text={text} />
        </>
    ) : null;
}

function ObservedValue<T>({
    observation,
    render,
}: {
    observation: PrintedObservation<T>;
    render: (value: T) => ReactNode;
}) {
    const { t } = useLocale();
    return observation.status === 'known' ? (
        render(observation.value)
    ) : (
        <span className="text-muted-foreground">
            {t(
                observation.status === 'absent'
                    ? 'catalog.public-cards.not-printed'
                    : 'catalog.public-cards.not-recorded',
            )}
        </span>
    );
}

function PrintedValue({ value }: { value: PrintedFieldValue }) {
    const { t } = useLocale();

    if (typeof value === 'boolean') {
        return t(value ? 'catalog.cards.yes' : 'catalog.cards.no');
    }
    if (!Array.isArray(value)) {
        return value;
    }
    if (value.length === 0) {
        return t('catalog.public-cards.empty-value');
    }
    if (value.every((item) => 'symbol' in item)) {
        return <CardCost components={value} />;
    }

    return (
        <ul className="space-y-1">
            {value.map((item, index) => {
                if ('text' in item) {
                    return (
                        <li key={index} lang={item.language ?? undefined}>
                            {item.text}
                        </li>
                    );
                }
                if ('type' in item) {
                    return (
                        <li key={index}>
                            {item.type} {item.value}
                        </li>
                    );
                }
                if ('label' in item) {
                    return (
                        <li key={index}>
                            {[item.label, item.value, item.unit]
                                .filter(Boolean)
                                .join(' ')}
                        </li>
                    );
                }
                return null;
            })}
        </ul>
    );
}

function CardTranscription({ snapshot }: { snapshot: PrintedSnapshot }) {
    const { t } = useLocale();
    const label = useCardLabel();
    const fields = Object.entries(snapshot.fields).filter(
        (entry): entry is [string, PrintedObservation<PrintedFieldValue>] =>
            entry[1] !== undefined,
    );

    return (
        <section className="space-y-4 rounded-xl border border-border bg-card p-5">
            <h2 className="font-display text-2xl font-bold">
                {t('catalog.public-cards.printed')}
            </h2>
            {fields.length > 0 && (
                <dl className="grid gap-4 sm:grid-cols-2">
                    {fields.map(([key, observation]) => (
                        <div key={key} className="min-w-0">
                            <dt className="text-xs text-muted-foreground">
                                {label('fields', key)}
                            </dt>
                            <dd className="mt-1 text-sm whitespace-pre-wrap">
                                <ObservedValue
                                    observation={observation}
                                    render={(value) => (
                                        <PrintedValue value={value} />
                                    )}
                                />
                            </dd>
                        </div>
                    ))}
                </dl>
            )}
            <div className="text-sm">
                <h3 className="mb-2 text-xs text-muted-foreground">
                    {t('catalog.cards.abilities')}
                </h3>
                <ObservedValue
                    observation={snapshot.blocks}
                    render={(blocks) =>
                        blocks.length > 0 ? (
                            <ul className="divide-y divide-border">
                                {blocks.map((block, index) => (
                                    <li key={index} className="space-y-2 py-3">
                                        <Badge variant="secondary">
                                            {label('blocks', block.kind)}
                                        </Badge>
                                        <dl className="space-y-2">
                                            {(
                                                [
                                                    [
                                                        t(
                                                            'catalog.public-cards.name',
                                                        ),
                                                        block.title,
                                                    ],
                                                    [
                                                        t(
                                                            'catalog.public-cards.rules-text',
                                                        ),
                                                        block.text,
                                                    ],
                                                    [
                                                        t('catalog.cards.cost'),
                                                        block.cost,
                                                    ],
                                                    [
                                                        t(
                                                            'catalog.cards.value',
                                                        ),
                                                        block.value,
                                                    ],
                                                ] as const
                                            ).map(([field, observation]) => (
                                                <div key={field}>
                                                    <dt className="text-xs text-muted-foreground">
                                                        {field}
                                                    </dt>
                                                    <dd className="mt-1 whitespace-pre-wrap">
                                                        <ObservedValue<PrintedFieldValue>
                                                            observation={
                                                                observation
                                                            }
                                                            render={(value) => (
                                                                <PrintedValue
                                                                    value={
                                                                        value
                                                                    }
                                                                />
                                                            )}
                                                        />
                                                    </dd>
                                                </div>
                                            ))}
                                        </dl>
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            t('catalog.public-cards.empty-value')
                        )
                    }
                />
            </div>
        </section>
    );
}

export function CardRules({
    reference,
    printedSnapshot,
}: {
    reference: CardReferenceView;
    printedSnapshot: PrintedSnapshot | null;
}) {
    const { t, date } = useLocale();
    const label = useCardLabel();

    return (
        <div className="space-y-5 [overflow-wrap:anywhere]">
            {reference.description.value !== null && (
                <section>
                    <h2 className="mb-2 font-display text-xl font-bold">
                        {t('catalog.public-cards.description')}
                    </h2>
                    <p className="text-sm leading-7 whitespace-pre-wrap text-muted-foreground">
                        <CardText text={reference.description} />
                    </p>
                </section>
            )}
            {(reference.fields.length > 0 ||
                reference.abilities.length > 0 ||
                reference.verifiedOn) && (
                <section className="space-y-4 rounded-xl border border-border bg-card p-5">
                    <h2 className="font-display text-2xl font-bold">
                        {t('catalog.public-cards.rules')}
                    </h2>
                    {reference.fields.length > 0 && (
                        <dl className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            {reference.fields.map((field) => (
                                <div
                                    key={field.key}
                                    className="min-w-0 rounded-lg border border-border bg-background/40 p-3"
                                >
                                    <dt className="text-xs text-muted-foreground">
                                        {field.key === 'lore'
                                            ? label('fields', field.key)
                                            : field.label}
                                    </dt>
                                    <dd
                                        lang={field.language ?? undefined}
                                        className="mt-1 text-sm font-semibold [overflow-wrap:anywhere]"
                                    >
                                        {field.cost !== null ? (
                                            <CardCost components={field.cost} />
                                        ) : field.value === '' ? (
                                            t(
                                                'catalog.public-cards.empty-value',
                                            )
                                        ) : (
                                            (field.value ??
                                            t('catalog.public-cards.unknown'))
                                        )}
                                    </dd>
                                </div>
                            ))}
                        </dl>
                    )}
                    {reference.abilities.length > 0 && (
                        <ol className="divide-y divide-border">
                            {reference.abilities.map((ability) => (
                                <li
                                    key={ability.key}
                                    className="space-y-2 py-3"
                                >
                                    <div className="flex flex-wrap items-baseline gap-2">
                                        <Badge variant="secondary">
                                            {label('blocks', ability.kind)}
                                        </Badge>
                                        {ability.title.value !== null && (
                                            <h3 className="font-semibold">
                                                <CardText
                                                    text={ability.title}
                                                />
                                            </h3>
                                        )}
                                        {ability.value !== null && (
                                            <span className="ml-auto font-semibold tabular-nums">
                                                {ability.value}
                                            </span>
                                        )}
                                    </div>
                                    {ability.cost.length > 0 && (
                                        <CardCost components={ability.cost} />
                                    )}
                                    {ability.text.value !== null && (
                                        <p className="text-sm leading-6 whitespace-pre-wrap">
                                            <CardText text={ability.text} />
                                        </p>
                                    )}
                                </li>
                            ))}
                        </ol>
                    )}
                    {reference.verifiedOn && (
                        <p className="text-xs text-muted-foreground">
                            {t('catalog.cards.verified_on')}{' '}
                            <time dateTime={reference.verifiedOn}>
                                {date(reference.verifiedOn)}
                            </time>
                        </p>
                    )}
                </section>
            )}
            {printedSnapshot && (
                <CardTranscription snapshot={printedSnapshot} />
            )}
            {reference.flavorText.value !== null && (
                <section>
                    <h2 className="mb-2 font-display text-xl font-bold">
                        {t('catalog.public-cards.flavor')}
                    </h2>
                    <blockquote className="border-l-2 border-border pl-4 text-sm leading-7 whitespace-pre-wrap text-muted-foreground italic">
                        <CardText text={reference.flavorText} />
                    </blockquote>
                </section>
            )}
            {reference.externalReferences.length > 0 && (
                <section>
                    <h2 className="mb-2 font-display text-xl font-bold">
                        {t('catalog.public-cards.external-references')}
                    </h2>
                    <ul className="space-y-2 text-sm text-muted-foreground">
                        {reference.externalReferences.map(
                            ({ kind, identifier, url }, index) => (
                                <li key={index}>
                                    {kind} ·{' '}
                                    {url ? (
                                        <a
                                            className="text-brand-highlight hover:underline"
                                            href={url}
                                        >
                                            {identifier}
                                        </a>
                                    ) : (
                                        identifier
                                    )}
                                </li>
                            ),
                        )}
                    </ul>
                </section>
            )}
        </div>
    );
}
