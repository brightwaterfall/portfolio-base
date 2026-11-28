// Screenshots every project in projects.json with headless Chrome (DevTools protocol, no packages needed):
// a desktop view (1440 x 1000) and a phone view (390 x 1200), saved to _build/shots/<slug>-desktop.png / -mobile.png.
// Cookie banners and newsletter pop-ups are hidden with CSS before the shot (nothing is clicked or accepted).
// Already captured projects are skipped; pass --force to capture them again, or slugs to capture only those.
//   node "_build/capture.mjs" [--force] [slug ...]
import fs from 'node:fs';
import path from 'node:path';
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const OUT = path.join(HERE, 'shots');
fs.mkdirSync(OUT, { recursive: true });
const args = process.argv.slice(2);
const force = args.includes('--force');
const settle = +(args.find(a => a.startsWith('--wait=')) || '--wait=3500').slice(7); // ms to wait after load (slow sites: --wait=12000)
const only = args.filter(a => !a.startsWith('--'));
export const slug = u => new URL(u).host.replace(/^www\./, '') + new URL(u).pathname.replace(/\/$/, '').replace(/[^a-z0-9]+/gi, '-');
const projects = JSON.parse(fs.readFileSync(path.join(HERE, 'projects.json'), 'utf8'))
  .map(p => ({ ...p, slug: slug(p.url) }))
  .filter(p => (only.length ? only.includes(p.slug) : true))
  .filter(p => force || !fs.existsSync(path.join(OUT, p.slug + '-mobile.png')));

const chrome = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const dbg = 9300 + Math.floor(Math.random() * 500);
const profile = path.join(process.env.TEMP || '.', 'au-capture-' + dbg);
const proc = spawn(chrome, ['--headless=new', `--remote-debugging-port=${dbg}`, `--user-data-dir=${profile}`, '--hide-scrollbars',
  '--no-first-run', '--no-default-browser-check', '--mute-audio', 'about:blank'], { stdio: 'ignore' });
const sleep = ms => new Promise(r => setTimeout(r, ms));
async function getJson(u, o) { for (let i = 0; i < 80; i++) { try { return await (await fetch(u, o)).json(); } catch { await sleep(250); } } throw new Error('Chrome did not start'); }
await getJson(`http://127.0.0.1:${dbg}/json/version`);

// CSS that hides the usual cookie banners, chat bubbles and pop-ups (shots are of the page, not of the overlays).
const HIDE = `
  [id*="cookie" i], [class*="cookie" i], [id*="consent" i], [class*="consent" i], [id*="gdpr" i], [class*="gdpr" i],
  [id*="onetrust" i], [class*="onetrust" i], #CybotCookiebotDialog, [id*="usercentrics" i], .cc-window, .cky-consent-container,
  [class*="klaviyo" i][role="dialog"], .needsclick.kl-private-reset-css-Xuajs1, [id*="attentive" i], [class*="privy" i],
  [id*="popup" i], [class*="popup" i]:not(body):not(html), [class*="newsletter-modal" i], [aria-modal="true"],
  iframe[title*="chat" i], [id*="intercom" i], [class*="intercom" i], #hubspot-messages-iframe-container, [id*="tidio" i],
  [id*="gorgias" i], [class*="gorgias" i], [id*="shopify-pc__banner" i], .shopify-section-group-overlay-group dialog
  { display: none !important; visibility: hidden !important; }
  html, body { overflow: auto !important; }`;

async function tab() {
  const target = await getJson(`http://127.0.0.1:${dbg}/json/new?about:blank`, { method: 'PUT' });
  const ws = new WebSocket(target.webSocketDebuggerUrl);
  await new Promise(r => ws.addEventListener('open', r, { once: true }));
  let seq = 0; const pending = new Map(); const listeners = [];
  ws.addEventListener('message', ev => { const m = JSON.parse(ev.data); if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); } else if (m.method) listeners.forEach(l => l(m)); });
  const send = (method, params = {}) => new Promise(r => { const id = ++seq; pending.set(id, r); ws.send(JSON.stringify({ id, method, params })); });
  await send('Page.enable');
  return { send, listeners, close: () => ws.close() };
}

async function shoot(t, p, kind) {
  const [w, h, mobile] = kind === 'desktop' ? [1440, 1000, false] : [390, 1200, true];
  await t.send('Emulation.setDeviceMetricsOverride', { width: w, height: h, deviceScaleFactor: 1, mobile });
  await t.send('Emulation.setTouchEmulationEnabled', { enabled: mobile });
  const loaded = new Promise(r => { const l = m => { if (m.method === 'Page.loadEventFired') { t.listeners.splice(t.listeners.indexOf(l), 1); r(); } }; t.listeners.push(l); });
  const nav = await t.send('Page.navigate', { url: p.shot || p.url }); // "shot": screenshot another address (e.g. a local copy)
  if (nav.result?.errorText) throw new Error(nav.result.errorText);
  await Promise.race([loaded, sleep(40000)]);
  await sleep(settle);
  // Scroll down and back so lazy images and reveal animations load, then hide overlays.
  await t.send('Runtime.evaluate', { expression: `(async () => { for (let y = 0; y < 2400; y += 400) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } scrollTo(0, 0); })()`, awaitPromise: true });
  await t.send('Runtime.evaluate', { expression: `(() => { const s = document.createElement('style'); s.textContent = ${JSON.stringify(HIDE)}; document.documentElement.appendChild(s); })()` });
  await sleep(2500);
  const info = (await t.send('Runtime.evaluate', { expression: 'JSON.stringify({ title: document.title, text: (document.body && document.body.innerText || "").slice(0, 300) })', returnByValue: true })).result?.result?.value;
  // Desktop: the top 1700px of the page (more than one screen, so the preview card can show a tall page).
  const clipH = kind === 'desktop' ? 1700 : h;
  const shot = await t.send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: kind === 'desktop', clip: { x: 0, y: 0, width: w, height: clipH, scale: 1 } });
  if (!shot.result?.data) throw new Error('no screenshot');
  fs.writeFileSync(path.join(OUT, `${p.slug}-${kind}.png`), Buffer.from(shot.result.data, 'base64'));
  return JSON.parse(info || '{}');
}

const report = [];
const queue = [...projects];
await Promise.all(Array.from({ length: 4 }, async () => {
  const t = await tab();
  while (queue.length) {
    const p = queue.shift();
    try {
      const info = await shoot(t, p, 'desktop');
      await shoot(t, p, 'mobile');
      const blocked = /access denied|just a moment|attention required|verify you are human|403 forbidden|captcha|blocked/i.test(info.title + ' ' + info.text);
      report.push(`${blocked ? 'CHECK' : 'ok   '} ${p.slug}  "${(info.title || '').slice(0, 60)}"`);
    } catch (e) {
      report.push(`FAIL  ${p.slug}  ${e.message}`);
    }
    console.log(report[report.length - 1]);
  }
  t.close();
}));
proc.kill();
console.log(`\n${report.filter(r => r.startsWith('ok')).length} ok, ${report.filter(r => !r.startsWith('ok')).length} to check`);
process.exit(0);
