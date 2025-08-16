<?php
header('Content-Type: application/xml; charset=utf-8');
$base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
$paths = [
  '/', '/about.php', '/how-it-works.php', '/faq.php', '/contact.php', '/blog.php'
];
$lastmod = gmdate('Y-m-d');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($paths as $p) {
  echo "  <url>\n";
  echo "    <loc>" . htmlspecialchars($base . $p, ENT_QUOTES, 'UTF-8') . "</loc>\n";
  echo "    <lastmod>{$lastmod}</lastmod>\n";
  echo "    <changefreq>weekly</changefreq>\n";
  echo "    <priority>0.7</priority>\n";
  echo "  </url>\n";
}
echo "</urlset>\n";
