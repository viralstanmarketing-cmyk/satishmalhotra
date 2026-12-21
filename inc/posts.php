<?php
require_once __DIR__.'/db.php';
/** Blog posts: from the database when available (managed in /admin), otherwise the static fallback. Returns slug => post. */
function get_posts($onlyPublished = true){
  $p = db();
  if ($p) {
    try {
      $sql = 'SELECT * FROM posts'.($onlyPublished ? " WHERE status='published'" : '').' ORDER BY published_at DESC, id DESC';
      $out = [];
      foreach ($p->query($sql) as $r) $out[$r['slug']] = post_shape($r);
      return $out;
    } catch (Throwable $e) { error_log($e->getMessage()); }
  }
  return require __DIR__.'/posts-static.php';
}
function post_shape($r){
  return ['id'=>$r['id'] ?? 0,'title'=>$r['title'],'desc'=>$r['description'],'cat'=>$r['category'],'date'=>$r['published_at'],'read'=>$r['read_time'],
    'img'=>$r['image'],'imgalt'=>$r['image_alt'],'body'=>$r['body'],'status'=>$r['status'],'updated'=>$r['updated_at'] ?? $r['published_at']];
}
function seed_posts(PDO $p){
  if ((int)$p->query('SELECT COUNT(*) c FROM posts')->fetch()['c'] > 0) return;
  $st = $p->prepare('INSERT INTO posts (slug,title,description,category,read_time,image,image_alt,body,status,published_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
  foreach (require __DIR__.'/posts-static.php' as $slug=>$x)
    $st->execute([$slug,$x['title'],$x['desc'],$x['cat'],$x['read'],$x['img'],$x['imgalt'],$x['body'],'published',$x['date'],date('Y-m-d H:i:s')]);
}
function slugify($s){ $s = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $s), '-')); return $s !== '' ? substr($s, 0, 90) : 'post-'.time(); }
