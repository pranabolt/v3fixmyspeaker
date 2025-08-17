<?php
header('Content-Type: application/xml; charset=utf-8');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = $host ? ($scheme . '://' . $host) : '';

$paths = [
	'/',
	'/about.php',
	'/how-it-works.php',
	'/faq.php',
	'/contact.php',
	'/blog.php',
];

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($paths as $p) {
	$loc = htmlspecialchars($base . $p, ENT_QUOTES, 'UTF-8');
	echo "\n  <url><loc>{$loc}</loc></url>";
}
echo "\n</urlset>\n";

