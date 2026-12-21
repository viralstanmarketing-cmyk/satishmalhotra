<?php
require_once __DIR__.'/config.php';
/** Small cached HTTP GET (1 hour); falls back to the last good copy if the network fails. */
function cached_get($url, $key, $ttl=3600){
  $f = __DIR__.'/cache/'.$key;
  if (is_file($f) && time()-filemtime($f) < $ttl) return file_get_contents($f);
  $d = '';
  if (function_exists('curl_init')) { $c = curl_init($url); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER=>1, CURLOPT_TIMEOUT=>6, CURLOPT_FOLLOWLOCATION=>1, CURLOPT_USERAGENT=>'Mozilla/5.0']); $d = (string)curl_exec($c); curl_close($c); }
  if (!$d) { $ctx = stream_context_create(['http'=>['timeout'=>6,'header'=>"User-Agent: Mozilla/5.0\r\n",'ignore_errors'=>true]]); $d = (string)@file_get_contents($url, false, $ctx); }
  if ($d && strlen($d) > 200) { @file_put_contents($f, $d); return $d; }
  return is_file($f) ? file_get_contents($f) : '';
}
function yt_latest($n=3){
  $x = cached_get('https://www.youtube.com/feeds/videos.xml?channel_id='.YT_CHANNEL_ID, 'yt.xml');
  $out = [];
  if (!$x) return $out;
  preg_match_all('#<entry>(.*?)</entry>#s', $x, $m);
  foreach (array_slice($m[1], 0, $n) as $e) {
    preg_match('#<yt:videoId>(.*?)</yt:videoId>#', $e, $id); preg_match('#<title>(.*?)</title>#s', $e, $t); preg_match('#<published>(.*?)</published>#', $e, $d);
    if ($id) $out[] = ['id'=>$id[1], 'title'=>html_entity_decode($t[1] ?? '', ENT_QUOTES, 'UTF-8'), 'date'=>$d[1] ?? ''];
  }
  return $out;
}
function fb_latest($n=3){
  // 1) live via Graph API when FB_PAGE_ID + FB_TOKEN are set; 2) otherwise the saved snapshot (inc/cache/fb-snapshot.json)
  if (FB_PAGE_ID && FB_TOKEN) {
    $j = json_decode(cached_get('https://graph.facebook.com/v19.0/'.FB_PAGE_ID.'/posts?fields=message,permalink_url,created_time&limit='.$n.'&access_token='.FB_TOKEN, 'fb.json'), true);
    if (!empty($j['data'])) return array_map(function($p){ return ['url'=>$p['permalink_url'] ?? FB_URL, 'time'=>$p['created_time'] ?? '', 'text'=>$p['message'] ?? '', 'type'=>'Post']; }, array_slice($j['data'],0,$n));
  }
  $f = __DIR__.'/cache/fb-snapshot.json';
  $j = is_file($f) ? json_decode(file_get_contents($f), true) : null;
  return $j['posts'] ?? [];
}
function social_section($cls = "", $withHead = true){
  $vids = yt_latest(3); $fb = fb_latest(3);
  ?>
<section class="section <?= e($cls) ?>" id="social"><div class="wrap">
  <?php if ($withHead): ?><div class="head center rv"><p class="eyebrow"><i></i>Latest updates</p><h2>Fresh from <em>YouTube &amp; Facebook.</em></h2><p>The newest videos and posts, updated automatically.</p></div><?php endif; ?>
  <div class="social-grid">
    <div class="rv">
      <div class="social-head"><h3>Latest on YouTube</h3><a href="<?= e(YT_URL) ?>" target="_blank" rel="noopener me">Subscribe ↗</a></div>
      <?php if ($vids): foreach ($vids as $v): $link='https://www.youtube.com/watch?v='.$v['id']; ?>
        <a class="vid" href="<?= e($link) ?>" target="_blank" rel="noopener">
          <span class="thumb"><img src="https://i.ytimg.com/vi/<?= e($v['id']) ?>/hqdefault.jpg" alt="Video thumbnail: <?= e($v['title']) ?>" width="480" height="360" loading="lazy" decoding="async"><i class="play" aria-hidden="true">▶</i></span>
          <span class="vt"><b><?= e($v['title']) ?></b><small><?= $v['date'] ? date('j F Y', strtotime($v['date'])) : '' ?> · Watch on YouTube</small></span>
        </a>
      <?php endforeach; else: ?><p class="disclaimer">Videos are loading slowly right now. <a href="<?= e(YT_URL) ?>" target="_blank" rel="noopener">Open the YouTube channel →</a></p><?php endif; ?>
    </div>
    <div class="rv">
      <div class="social-head"><h3>Latest on Facebook</h3><a href="<?= e(FB_URL) ?>" target="_blank" rel="noopener me">Follow ↗</a></div>
      <?php if ($fb): foreach (array_slice($fb,0,3) as $p): $txt = trim($p['text'] ?? ''); ?>
        <a class="fbpost" href="<?= e($p['url']) ?>" target="_blank" rel="noopener">
          <span class="fbi" aria-hidden="true">f</span>
          <span><small><?= e($p['type'] ?? 'Post') ?> · <?= !empty($p['time']) ? date('j F Y', strtotime($p['time'])) : '' ?><?= !empty($p['likes']) ? ' · ' . (int)$p['likes'] . ' likes' : '' ?></small><b><?= e($txt !== '' ? (strlen($txt) > 180 ? substr($txt, 0, 177).'…' : $txt) : 'New update on the Facebook page — tap to view') ?></b></span>
        </a>
      <?php endforeach; else: ?><p class="disclaimer">Open the <a href="<?= e(FB_URL) ?>" target="_blank" rel="noopener">Facebook page →</a></p><?php endif; ?>
      <p class="fbnote"><a class="btn btn-ghost" href="<?= e(FB_URL) ?>" target="_blank" rel="noopener me">See all posts on Facebook ↗</a></p>
    </div>
  </div>
</div></section>
<?php }
