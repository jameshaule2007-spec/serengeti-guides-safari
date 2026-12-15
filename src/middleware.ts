/**
 * Kwenye kurasa za /fr/ na /it/: links zote za ndani (href="/...") zinapewa prefix ya lugha,
 * ili mgeni abaki kwenye lugha yake. Links zenye hreflang (kitufe cha lugha) haziguswi.
 */
import { defineMiddleware } from 'astro:middleware';

const SKIP = /^\/(fr|it)(\/|$)|^\/(_astro|favicon|images|robots|sitemap)/;

export const onRequest = defineMiddleware(async (ctx, next) => {
  const res = await next();
  const m = ctx.url.pathname.match(/^\/(fr|it)(\/|$)/);
  if (!m || !(res.headers.get('content-type') ?? '').includes('text/html')) return res;
  const lang = m[1];
  const html = (await res.text()).replace(/<(a|form)\b[^>]*>/g, (tag) =>
    tag.includes('hreflang=')
      ? tag
      : tag.replace(/\b(href|action)="(\/[^"]*)"/, (all, attr, url) => (SKIP.test(url) ? all : `${attr}="/${lang}${url}"`))
  );
  return new Response(html, { status: res.status, headers: res.headers });
});
