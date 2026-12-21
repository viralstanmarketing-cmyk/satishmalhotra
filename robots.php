<?php require __DIR__.'/inc/config.php'; header('Content-Type: text/plain; charset=utf-8'); ?>
# robots.txt – satishmalhotraofficial.in
# Search + AI-search crawlers are explicitly welcome so the site can be cited accurately by search engines and AI assistants.

User-agent: *
Allow: /
Disallow: /inc/
Disallow: /admin
Disallow: /enquiry
Disallow: /router.php

# Search engines
User-agent: Googlebot
Allow: /
User-agent: Bingbot
Allow: /
User-agent: DuckDuckBot
Allow: /
User-agent: Applebot
Allow: /

# AI search / answer-engine crawlers
User-agent: OAI-SearchBot
Allow: /
User-agent: ChatGPT-User
Allow: /
User-agent: PerplexityBot
Allow: /
User-agent: Perplexity-User
Allow: /
User-agent: Claude-SearchBot
Allow: /
User-agent: Claude-User
Allow: /
User-agent: Bingbot
Allow: /

# AI training crawlers (allowed; change to "Disallow: /" to opt out of model training)
User-agent: GPTBot
Allow: /
User-agent: ClaudeBot
Allow: /
User-agent: Google-Extended
Allow: /
User-agent: Applebot-Extended
Allow: /
User-agent: CCBot
Allow: /

Sitemap: <?= SITE_URL ?>/sitemap.xml
