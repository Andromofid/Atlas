# Nuvora Travel performance measurements

## Six local routes

PHP 8.4.20, Laravel 12.74.0, Node 24.14.0 and Vite 7.3.8. Both passes used a production Vite build, the same PHP loopback server, three seeded excursions in isolated SQLite and storage, array sessions and cache, and debug disabled. One warm-up per route preceded three GETs per route. Times are median curl time to first byte, rounded to milliseconds. HTML bytes are uncompressed response body sizes. SQL counts cover each complete Laravel request.

| URL | TTFB before → after, ms | SQL before → after | HTML bytes before → after |
|---|---:|---:|---:|
| /en | 123 → 88 | 2 → 1 | 29,403 → 31,245 |
| /fr | 89 → 84 | 2 → 1 | 30,062 → 31,904 |
| /en/contact | 87 → 76 | 1 → 1 | 15,316 → 15,318 |
| /fr/contact | 93 → 65 | 1 → 1 | 15,577 → 15,579 |
| /en/excursions/ourika-valley | 101 → 85 | 2 → 2 | 23,810 → 24,438 |
| /fr/excursions/ourika-valley | 93 → 71 | 2 → 2 | 24,431 → 25,057 |

The SQL saving is reproducible. Individual timings varied substantially, including a 519 ms baseline contact request. All local medians met the 800 ms TTFB target. Production latency remains unverified. The responsive source lists account for most of the extra homepage and trip HTML. French returned slightly more text on each route.

Chrome and Edge were installed. Permission to launch a separate headless Chrome profile was declined. Lighthouse was unavailable on PATH and in project dependencies. For **every route and viewport**, Lighthouse score, LCP element and time, CLS and shift sources, FCP, TBT, main-thread time, resource waterfall, request count, and total/JS/CSS/image/font browser transfer sizes are unavailable. There are no local browser interaction timings or production INP data. The HTTP tests do not distinguish mobile and desktop. The five requested widths, wrapping, clipping and country picker behavior still need visual checks.

## Production assets

Decimal kB, as reported by Vite. Gzip values are build estimates. A browser may fetch a subset of these files.

| Asset | Before | After |
|---|---:|---:|
| Shared JS, raw / gzip kB | 116.06 / 42.12 | 56.95 / 20.46 |
| Shared CSS, raw / gzip kB | 52.24 / 9.16 | 49.34 / 8.64 |
| Booking phone JS, raw / gzip kB | 49.10 / 16.47 | 48.95 / 16.41 |
| Booking phone CSS, raw / gzip kB | 14.63 / 3.14 | 14.63 / 3.14 |
| Phone formatter, raw / gzip kB | 264.60 / 58.58 | 264.60 / 58.58 |
| WOFF2 build files | 11 files, about 308 kB | 2 files, 86,660 bytes |
| Homepage hero | 187,406-byte JPEG | 98,038-byte WebP, JPEG fallback |
| Ourika cover | 2,716,093-byte PNG | 27,658 / 97,092 / 185,638 bytes at 480 / 960 / 1440 px |

All three Ourika variants returned HTTP 200 and the listed payload sizes. Which candidate a device selects depends on viewport, DPR and browser behavior. The phone formatter remains the largest JS chunk. Only the booking phone input triggers the widget and utilities. The homepage and contact form share the smaller JS entry. The original font CSS already specified Unicode ranges, so removing nine build outputs does not establish nine fewer requests.

## Implementation and verification

- The homepage passes its existing active excursion collection to the footer. Other pages select only ID, slug and titles. Changes remain visible on the next request.
- Repository inspection found one Alpine start and no Axios callers across public and admin code. The unused bootstrap module and direct dependency were removed. Forms retain Laravel CSRF tokens and native POST handling. A fast booking submit waits for the widget and formatter, with duplicate-submit protection while loading. An unavailable formatter prompts for an international number when needed.
- The shared CSS now implements the existing Alpine x-cloak attributes for the menu, transfer panel, error text and floating button. Both variable typefaces keep their weight ranges and swap behavior. The packaged Latin ranges include French accents, œ, Œ, curly punctuation and the euro sign. Other scripts use the existing fallback stacks.
- The starting checkout had optimized Open Graph images and a shared JSON-LD image lookup. Its visible hero was a CSS background, and card and detail views referenced original PNGs. The hero now exposes one picture in HTML with the same centered crop and gradient. The excursion views keep their aspect-ratio containers, lazy card loading and eager detail image. No preload or priority override was introduced without an LCP trace.
- Existing local PNG covers can be prepared once with `php artisan excursions:prepare-covers`. Admin uploads prepare eligible variants, and replacement/removal cleans them up. Public rendering only reads their local width manifest. Other formats, remote disks, and unprepared covers use the configured original URL. Derivatives were generated for the two matching seed PNGs present in workspace storage. The three-trip measurement fixture was separate.
- Before changes, PHPUnit reported 13 passed and 1 failed (1,737 assertions). After changes, 13 passed and 1 failed (1,742 assertions). The same starter test expected HTTP 200 at the existing root redirect. Canonical URLs, hreflang, robots, sitemap, JSON-LD, Open Graph, booking prefill, admin cover creation/replacement/removal and responsive image assertions passed.
- Both Vite builds passed. The compiled CSS contains the cloak rule. JS syntax checks, scoped PHP syntax/Pint checks and git diff whitespace checks passed. Three simulated delayed phone submits covered a duplicate click, module failure with national input, and module failure with international input. They exercise the submit handler without a browser or external submission.
- Isolated `php artisan optimize` successfully cached configuration, events, routes and views. The cached excursion route resolved. Application and route code contained no direct env() calls. Development cache paths and the environment file were left intact.

## Production release checklist

1. Set production environment values through deployment configuration, including APP_ENV=production, APP_DEBUG=false and the correct canonical APP_URL. Point the web root at public. Verify public storage URLs, write permissions, and GD WebP support.
2. Build the release with `composer install --no-dev --optimize-autoloader`, `npm ci`, and `npm run build`. Deploy the manifest and matching assets together. Keep previous hashed assets available during rollout.
3. With shared public storage mounted, run `php artisan excursions:prepare-covers` for existing local PNG uploads. Verify actual WebP responses and the original fallback. Run `php artisan optimize` against the final release environment. Verify web-SAPI OPcache is enabled and reload workers or PHP-FPM through the host's normal release mechanism if required. CLI inspection alone cannot verify serving workers.
4. Verify headers through the actual host or CDN. The checked-in Apache .htaccess handles routing. The production server and installed compression modules are unknown.
   - **Apache** — configure mod_deflate or available mod_brotli for compressible HTML, CSS, JS, JSON, XML and SVG. Use mod_headers to scope one-year public immutable caching to content-hashed Vite assets under /build/assets/.
   - **Nginx** — configure gzip or available Brotli for the same text types. Scope the immutable header to the hashed asset location, serve files directly, and return 404 for missing build assets.
   - On either server, verify Content-Encoding and Vary: Accept-Encoding. JPEG, WebP and WOFF2 already use compressed formats. Use validators or short lifetimes for stable logo, hero and regenerated image URLs. Keep sitemap updates immediately visible and retain private handling of forms, confirmations, sessions, login and admin pages.
5. Smoke-test both locales on the released assets and remeasure through the real deployment. [Laravel deployment](https://laravel.com/docs/12.x/deployment) · [HTTP cache directives](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/Cache-Control)

## Chrome DevTools verification

Use isolated test data. Open the six routes above. In Network, disable cache, record the network and CPU settings, and repeat each Lighthouse mobile and desktop run three times. Save medians and waterfalls. In Performance, select the LCP event and inspect its element, discovery time and resource priority. Inspect layout-shift clusters, font requests, long tasks, request counts and transferred bytes by resource type. Verify a single selected hero or cover candidate, including after replacing a test cover.

At 360, 390, 768, 1024 and 1440 px, inspect both languages for horizontal scrolling, clipped controls, flash of hidden panels, phone initialization jumps and accented text. Open and close navigation, switch languages, toggle transfer and excursion tabs, choose an excursion and date, change passengers and verify the prefilled date and displayed estimate. Type into contact fields and select a phone country on the booking form. Block POST requests while testing fast submission. Inspect the Interactions track for individual interaction latency.

Compare LCP ≤ 2.5 s, CLS ≤ 0.1, FCP ≤ 1.8 s, TBT ≤ 200 ms and Lighthouse ≥ 90 per device profile. Use production field data at the 75th percentile for LCP, CLS and the 200 ms INP target; record lab interaction timings separately. [Web Vitals measurement guidance](https://web.dev/articles/vitals)

## Changed files

| Area | Paths |
|---|---|
| Cover preparation and cleanup | app/Support/ResponsiveCover.php (new), app/Http/Controllers/Admin/ExcursionController.php, routes/console.php |
| Database and footer | app/Providers/AppServiceProvider.php, resources/views/layouts/app.blade.php, resources/views/components/footer.blade.php |
| Page images | public/images/hero.webp (new), resources/views/components/hero.blade.php, resources/views/components/cover-image.blade.php (new), resources/views/home.blade.php, resources/views/excursions/show.blade.php |
| CSS and JavaScript | resources/css/app.css, resources/js/app.js, resources/js/phone.js, resources/js/bootstrap.js (removed), package.json, package-lock.json |
| Regression checks and measurements | tests/Feature/OpenGraphTest.php, step-11-performance.md (new) |
| Generated local outputs | public/build/manifest.json and public/build/assets/; storage/app/public/responsive/ contains width manifests and WebP files for the local Ourika and Agafay PNGs |

