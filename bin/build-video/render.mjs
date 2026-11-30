// Renderē scene.html kadrus ar Playwright (sistēmas Chrome) un salīmē MP4/WebM ar ffmpeg.
//   cd bin/build-video && npm install && node render.mjs
import { chromium } from 'playwright-core';
import { execFileSync } from 'node:child_process';
import { mkdirSync, rmSync, existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const here = path.dirname(fileURLToPath(import.meta.url));
const out = path.resolve(here, '../../public/assets/video');
const frames = path.join(here, 'frames');
const FPS = 30, DURATION = 10;
const CHROME = process.env.CHROME_PATH || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';

rmSync(frames, { recursive: true, force: true });
mkdirSync(frames, { recursive: true });
mkdirSync(out, { recursive: true });

const browser = await chromium.launch({ executablePath: existsSync(CHROME) ? CHROME : undefined, headless: true });
const page = await browser.newPage({ viewport: { width: 1200, height: 1000 }, deviceScaleFactor: 1 });
await page.goto('file://' + path.join(here, 'scene.html'));
await page.evaluate(() => document.fonts.ready);
await page.waitForTimeout(500);

const total = FPS * DURATION;
for (let i = 0; i < total; i++) {
  await page.evaluate((t) => window.render(t), i / FPS);
  await page.screenshot({ path: path.join(frames, `f${String(i).padStart(4, '0')}.png`) });
  if (i % 30 === 0) process.stdout.write(`kadrs ${i}/${total}\n`);
}
// Poster — brīdis, kad redzamas visas trīs kartītes
await page.evaluate(() => window.render(4.4));
await page.screenshot({ path: path.join(out, 'hero-poster.jpg'), type: 'jpeg', quality: 82 });
await browser.close();

const input = ['-y', '-loglevel', 'error', '-framerate', String(FPS), '-i', path.join(frames, 'f%04d.png')];
execFileSync('ffmpeg', [...input, '-c:v', 'libx264', '-preset', 'slow', '-crf', '24', '-pix_fmt', 'yuv420p', '-movflags', '+faststart', '-an', path.join(out, 'hero.mp4')], { stdio: 'inherit' });
execFileSync('ffmpeg', [...input, '-c:v', 'libvpx-vp9', '-crf', '36', '-b:v', '0', '-row-mt', '1', '-pix_fmt', 'yuv420p', '-an', path.join(out, 'hero.webm')], { stdio: 'inherit' });
rmSync(frames, { recursive: true, force: true });
console.log('Gatavs →', out);
