/**
 * Picha za MAJARIBIO (test) — mteja aliomba picha za wanyama kila sehemu hadi picha halisi zifike.
 * <Photo> isiyo na `src` inatafuta neno kwenye maelezo (alt, kwa Kiingereza) na kuchagua picha
 * kutoka /public/images/test/<jina>.jpg. Faili lisipokuwepo, placeholder ya zamani inabaki.
 * Picha halisi zikifika: pitisha `src` (inashinda hii) au futa folda ya test.
 */
import fs from 'node:fs';
import path from 'node:path';
import fr from '../i18n/fr.json';
import it from '../i18n/it.json';

// mpangilio ni muhimu: kanuni ya kwanza inayolingana inashinda; ikiwa na picha kadhaa, moja huchaguliwa kwa maelezo
const rules: [RegExp, string[]][] = [
  [/leopard|cheetah|lion|big cat/i, ['leopard']],
  [/rhino|crater|ngorongoro/i, ['rhino']],
  [/giraffe|meru/i, ['giraffe', 'giraffe-2']],
  [/zebra|wildebeest|migration|crossing|calving|calf|herd/i, ['zebra', 'zebra-2']],
  [/impala|antelope|gazelle/i, ['impala']],
  [/acacia|plains|serengeti|savanna/i, ['giraffe', 'zebra']],
];
// picha zote za majaribio (mteja alizituma kwenye chat, Des 2026)
const pool = ['leopard', 'giraffe', 'zebra-2', 'rhino', 'impala', 'giraffe-2', 'zebra', 'meerkat'];

// tafsiri -> Kiingereza (alt hufika ikiwa imetafsiriwa kwa FR/IT)
const toEn = new Map<string, string>();
for (const dict of [fr, it] as Record<string, string>[]) for (const [en, t] of Object.entries(dict)) if (!toEn.has(t)) toEn.set(t, en);

const dir = path.join(process.cwd(), 'public/images/test');
const has = (n: string) => fs.existsSync(path.join(dir, `${n}.jpg`));

export function testPhoto(alt: string): string | undefined {
  const en = toEn.get(alt) ?? alt;
  let h = 0;
  for (const c of en) h = (h * 31 + c.charCodeAt(0)) >>> 0;
  const pick = (names: string[]) => {
    const avail = names.filter(has);
    return avail.length ? avail[h % avail.length] : undefined;
  };
  const rule = rules.find(([re]) => re.test(en));
  const name = (rule && pick(rule[1])) ?? pick(pool);
  return name ? `/images/test/${name}.jpg` : undefined;
}
