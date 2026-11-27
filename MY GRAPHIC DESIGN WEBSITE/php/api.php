<?php
// Public read-only JSON API used by the website.
require_once __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');

$services=$db->query("SELECT id,category,name,description,price,icon FROM services ORDER BY category,id")->fetchAll(PDO::FETCH_ASSOC);
$portfolio=$db->query("SELECT id,title,category,image FROM portfolio ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$testimonials=$db->query("SELECT id,customer_name,service,quote,rating FROM testimonials ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
if(!$services){$services=[['name'=>'Graphic Design','description'=>'Custom visual solutions','price'=>0,'icon'=>'✦','category'=>'Design'],['name'=>'Logo Design','description'=>'Distinctive professional logos','price'=>0,'icon'=>'♛','category'=>'Design'],['name'=>'Printing','description'=>'Quality print services','price'=>0,'icon'=>'▣','category'=>'Printing']];}
if(!$portfolio){$portfolio=[];}
echo json_encode(['services'=>$services,'portfolio'=>$portfolio,'testimonials'=>$testimonials],JSON_UNESCAPED_UNICODE);
