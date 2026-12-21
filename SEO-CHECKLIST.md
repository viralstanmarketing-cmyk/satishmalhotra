# SEO / AEO / GEO / AI-SEO checklist – status for satishmalhotraofficial.in

✅ = built into the code  ·  🟡 = needs one action from you (cannot be done from code)  ·  ➖ = not applicable / deliberately not faked

## 1. On-Page SEO
✅ Meta title (≤~60 chars, unique per page) · ✅ Meta description (~150 chars, unique) · ✅ Primary keyword (Satish Malhotra, ADCP Punjab Police, Ludhiana) · ✅ Secondary/semantic keywords (Kusht Ashram, Rocball, Rajiv Gandhi Award, NRI guidance…) · ✅ Search intent (who-is / biography / contact / guidance pages)
✅ Heading hierarchy: exactly one H1 per page, H2→H3 below · ✅ Clean URLs (/about, /blog/slug) · ✅ Descriptive image ALT on every image · ✅ Internal linking (nav, footer, in-content, "keep reading") · ✅ External links minimal (Maps/WhatsApp only)
✅ Canonical on every page · ✅ Readable short paragraphs · ✅ No duplicate content (each page has its own topic) · ✅ No keyword cannibalisation (one page per intent) · ✅ Open Graph (+ 1200×630 image) · ✅ Twitter/X Card

## 2. Technical SEO
✅ XML sitemap (/sitemap.xml, with images + hreflang) · ✅ robots.txt (/robots.txt) · ✅ HTTPS + www→non-www 301 (.htaccess) · ✅ Mobile responsive · ✅ Core Web Vitals: width/height on all images (CLS), lazy-loading, WebP, preload hero, deferred JS, no layout-blocking fonts (INP/LCP)
✅ Crawlable/indexable · ✅ Semantic HTML (header/nav/main/article/section/footer) · ✅ 301 for old .php URLs · ✅ Custom 404 (noindex) · ✅ Breadcrumbs (visible + schema) · ✅ Image optimisation (3.7 MB hero JPG → ~100 KB WebP) · ✅ One CSS + one JS file · ✅ Browser caching + gzip (.htaccess) · ✅ hreflang en-IN + x-default · ✅ Structured data validated (JSON-LD parses on every page)
✅ IndexNow: key file `/b7e2c91d4f6a48e0a35d7c1f92e8b604.txt` + `php indexnow.php` after each deploy
🟡 `documents/mr-satish-malhotra.pdf` is 60 MB – compress it (e.g. Adobe "Reduce file size" / ilovepdf) to <10 MB for speed.

## 3. AEO – Answer Engine Optimisation
✅ Question keywords & conversational Q&A (14-question FAQ page + 6 on home) · ✅ Direct-answer boxes at the top of Home, About, Career, Community · ✅ FAQPage schema · ✅ Definition-style intro ("Satish Malhotra is…") · ✅ Question headings · ✅ Step-by-step (How-to guide, Contact steps; HowTo schema) · ✅ Comparison/summary table (honours table) · ✅ Bullet lists · ✅ Voice-search-friendly natural phrasing

## 4. GEO – Generative Engine Optimisation
✅ Entity-first: one Person entity (@id) linked across WebSite/Organization/Service/BlogPosting · ✅ Topic cluster: career ↔ community ↔ guidance ↔ blog · ✅ Verified facts only (sourced from his documents & press; stated in /editorial-policy) · ✅ Author byline + credentials · ✅ E-E-A-T pages (About, Contact, Editorial, Privacy, Terms) · ✅ Case/record evidence (press clippings, photos) · ✅ Publication + updated dates · ✅ Consistent brand/NAP (Name, Phone, Ludhiana)
🟡 Brand mentions / AI-citation monitoring: set up Ahrefs Brand Radar or manual weekly prompts ("Who is Satish Malhotra ADCP Ludhiana?") in ChatGPT, Gemini, Perplexity, Copilot.

## 5. AI SEO
✅ AI crawlers explicitly allowed in robots.txt (Googlebot, Bingbot, OAI-SearchBot, ChatGPT-User, PerplexityBot, Claude-SearchBot, Claude-User; training bots GPTBot/ClaudeBot/Google-Extended/CCBot allowed – flip to Disallow if you want to opt out of training)
✅ Server-rendered HTML (no JS needed to read content) · ✅ JSON-LD everywhere · ✅ `/llms.txt` and `/llms-full.txt` (optional / experimental) · ✅ Natural-language content · ✅ Multimodal: captioned images + ImageObject schema
🟡 AI referral tracking: add GA4 ID in `inc/config.php` (GA_ID) – then filter sessions by source chatgpt.com / perplexity.ai / gemini.google.com / copilot.microsoft.com.

## 6. Schema markup
✅ Person · ✅ Organization · ✅ WebSite · ✅ WebPage / ProfilePage / ContactPage / CollectionPage · ✅ Service + ProfessionalService (LocalBusiness subtype) with free Offer · ✅ Article → BlogPosting · ✅ FAQPage · ✅ HowTo · ✅ BreadcrumbList · ✅ ImageObject
➖ Product, Review, AggregateRating, VideoObject: not applicable – no products, no genuine reviews and no videos were provided; fake reviews would violate Google policy and are deliberately NOT added. Add Review/Video schema only when real ones exist.

## 7. Trust & E-E-A-T
✅ About, Contact, Author profile/byline, business info, Portfolio (press + photos), Privacy, Terms & disclaimer, Editorial policy
🟡 Testimonials / genuine reviews / certifications: none supplied – send real ones (with permission) and they will be added.
🟡 Social profiles: add real URLs (Facebook, Instagram, X, YouTube, LinkedIn) – then add them as `sameAs` in `inc/schema.php` (biggest knowledge-graph win).

## 8. Local SEO
✅ Location keywords (Ludhiana, Punjab) · ✅ NAP consistency · ✅ Google Maps embed · ✅ geo meta + areaServed in schema
🟡 Google Business Profile & Bing Places: create/verify (needs OTP to his phone). 🟡 Local citations & backlinks (news sites, BJP Punjab pages, school/association sites linking to this domain).

## 9. Analytics & monitoring
🟡 Google Search Console: add domain, paste token in `GSC_VERIFY`, submit /sitemap.xml · 🟡 Bing Webmaster Tools: same with `BING_VERIFY` (or import from GSC) · 🟡 GA4: set `GA_ID` · 🟡 Rank tracking, backlink & CWV monitoring, quarterly audits (Ahrefs / PageSpeed Insights).
