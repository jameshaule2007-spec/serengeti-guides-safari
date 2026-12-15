/**
 * Lugha za website: Kiingereza (msingi, bila prefix), Kifaransa (/fr/) na Kiitaliano (/it/).
 * Tafsiri ziko kwenye fr.json na it.json: ufunguo = maandishi ya Kiingereza, thamani = tafsiri.
 * Neno lisilo na tafsiri linabaki Kiingereza (hakuna kinachovunjika).
 * Links za ndani zinapewa /fr/ au /it/ moja kwa moja na src/middleware.ts.
 */
import fr from './fr.json';
import it from './it.json';

export const langs = ['en', 'fr', 'it'] as const;
export type Lang = (typeof langs)[number];

export const langMeta: Record<Lang, { label: string; name: string; locale: string; og: string }> = {
  en: { label: 'EN', name: 'English (UK)', locale: 'en-GB', og: 'en_GB' },
  fr: { label: 'FR', name: 'Français', locale: 'fr-FR', og: 'fr_FR' },
  it: { label: 'IT', name: 'Italiano', locale: 'it-IT', og: 'it_IT' },
};

const dicts: Record<Lang, Record<string, string>> = { en: {}, fr, it };

/** Lugha kutoka params ya ukurasa ([...lang]) */
export const getLang = (param: string | undefined): Lang => (param === 'fr' || param === 'it' ? param : 'en');

/** Kitafsiri: t('Plan my safari') → 'Planifier mon safari' */
export const useT = (lang: Lang) => {
  const d = dicts[lang];
  return <T,>(s: T): T => {
    if (typeof s !== 'string' || !s) return s;
    if (COLLECT) COLLECT.add(s);
    return (d[s] ?? s) as T;
  };
};

// Wakati wa build na I18N_COLLECT=1: kusanya maandishi yote yanayotafsiriwa (scripts/i18n-collect)
const COLLECT: Set<string> | null = import.meta.env.SSR && process.env.I18N_COLLECT ? ((globalThis as any).__i18n ??= new Set<string>()) : null;
if (COLLECT && !(globalThis as any).__i18nHook) {
  (globalThis as any).__i18nHook = true;
  process.on('exit', () => {
    require('node:fs').writeFileSync(process.env.I18N_COLLECT!, JSON.stringify([...COLLECT].sort(), null, 1));
  });
}

/** Maandishi yenye namba: n(tr, '{n} days', 5) → '5 jours' */
export const fill = (s: string, vars: Record<string, string | number>) => s.replace(/\{(\w+)\}/g, (_, k) => String(vars[k] ?? ''));

/** Paths za kila lugha kwa getStaticPaths (en = bila prefix) */
export const langPaths = () => langs.map((l) => ({ params: { lang: l === 'en' ? undefined : l } }));

/** Ondoa prefix ya lugha kwenye path: /fr/safaris/ → /safaris/ */
export const stripLang = (path: string) => path.replace(/^\/(fr|it)(?=\/|$)/, '') || '/';

/** Path ileile kwa lugha nyingine */
export const pathFor = (lang: Lang, path: string) => {
  const base = stripLang(path);
  return lang === 'en' ? base : `/${lang}${base === '/' ? '/' : base}`;
};

/** Tarehe kwa lugha husika */
export const fmtDate = (lang: Lang, d: string | Date, opts: Intl.DateTimeFormatOptions) =>
  new Date(d).toLocaleDateString(langMeta[lang].locale, opts);
