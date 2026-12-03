<?php
/** Synthetic load at G02 scale. Never run on production. */
if(PHP_SAPI!=='cli'||getenv('PDB_B02_CI')!=='1')exit(2);
$variant = getenv('PDB_VARIANT');
if (!in_array($variant, ['reference', 'candidate'], true) || getenv('WORDPRESS_TABLE_PREFIX') !== 'bench_') exit(2);
$_SERVER['HTTP_HOST'] = 'pdbb02.test';
define('WP_INSTALLING', true);
require '/var/www/html/wp-load.php';
require_once ABSPATH.'wp-admin/includes/upgrade.php';
if ($wpdb->prefix !== 'bench_') exit(2);
if (!is_blog_installed()) wp_install('Benchmark', 'pdb-bench', 'bench@example.invalid', false, '', bin2hex(random_bytes(24)));
echo "VARIANT $variant\n";
require ($variant === 'reference' ? '/repo/reference' : '/repo').'/progetto-hub/modulo-pdb-search-candidate/interface.php';
global $wpdb,$wp_rewrite;
$counts=['pdb_plant'=>261,'pdb_quote'=>390,'pdb_term'=>251,'pdb_medicine'=>218,'pdb_source'=>2636];
$wp_rewrite->set_permalink_structure('/%postname%/');
foreach($counts as $type=>$n)register_post_type($type,['public'=>true,'rewrite'=>['slug'=>$type]]);
register_taxonomy('pdb_family','pdb_plant',['public'=>true]);
require_once ABSPATH.'wp-admin/includes/upgrade.php';
$charset=$wpdb->get_charset_collate();$prefix=$wpdb->prefix.'pdb_';
if ($variant === 'reference') {
dbDelta("CREATE TABLE {$prefix}identifications (
id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
plant_id bigint(20) unsigned DEFAULT NULL,
quote_id bigint(20) unsigned DEFAULT NULL,
term_id bigint(20) unsigned DEFAULT NULL,
source_id bigint(20) unsigned DEFAULT NULL,
status varchar(32) NOT NULL,
source_locator varchar(120) NOT NULL DEFAULT '',
PRIMARY KEY  (id),
KEY plant_id (plant_id),
KEY quote_id (quote_id),
KEY term_id (term_id),
KEY source_id (source_id),
KEY status (status)
) $charset;");
function bulk($table,$columns,$rows,$formats){global $wpdb;
    foreach(array_chunk($rows,100) as $batch){
        $tuple='('.implode(',',$formats).')';$args=[];foreach($batch as $row)$args=array_merge($args,$row);
        $sql=$wpdb->prepare("INSERT INTO $table (".implode(',',$columns).") VALUES ".implode(',',array_fill(0,count($batch),$tuple)),$args);
        if($wpdb->query($sql)!==count($batch))throw new RuntimeException('fixture_insert');
    }
}
$id=1000;$posts=[];$meta=[];$ids=[];
$body=str_repeat('Testo sintetico per misurare la scansione del catalogo. ',40);
foreach($counts as $type=>$n){
    for($i=0;$i<$n;$i++){
        $id++;$ids[$type][]=$id;
        $title=$type==='pdb_plant'?'Pianta fixture '.($i%4===0?'Fico ':'').$i:($type==='pdb_quote'?'Passo fixture '.$i:($type==='pdb_source'?'Fonte fixture '.$i:'Scheda fixture '.$i));
        $posts[]=[$id,$type,'publish','',$title,'fixture-'.$id,$body,'','2026-01-01 00:00:00','2026-01-01 00:00:00'];
        if($type==='pdb_plant'){$meta[]=[$id,'pdb_scientific_name','Taxon fixture '.$i];$meta[]=[$id,'pdb_vernacular_names',$i%4===0?'Fico':'Altro'];}
        if($type==='pdb_source'){$meta[]=[$id,'pdb_authors','Autore fixture'];$meta[]=[$id,'pdb_source_type','book'];}
        if($type==='pdb_quote'){$meta[]=[$id,'pdb_bible_book','GEN'];$meta[]=[$id,'pdb_testament','AT'];}
        if($type==='pdb_term')$meta[]=[$id,'pdb_original_script','זית'];
    }
}
foreach(['pdb_medicine','pdb_source'] as $type)$posts[]=[++$id,$type,'draft','','Riservato fixture','fixture-'.$id,$body,'','2026-01-01 00:00:00','2026-01-01 00:00:00'];
bulk($wpdb->posts,['ID','post_type','post_status','post_password','post_title','post_name','post_content','post_excerpt','post_date','post_date_gmt'],$posts,['%d','%s','%s','%s','%s','%s','%s','%s','%s','%s']);
bulk($wpdb->postmeta,['post_id','meta_key','meta_value'],$meta,['%d','%s','%s']);
$edges=[];for($i=0;$i<750;$i++)$edges[]=[$i+1,$ids['pdb_plant'][$i%261],$ids['pdb_quote'][$i%390],$ids['pdb_term'][$i%251],$ids['pdb_source'][$i%2636],['consolidata','probabile','controversa'][$i%3],'fixture p. 1'];
bulk($prefix.'identifications',['id','plant_id','quote_id','term_id','source_id','status','source_locator'],$edges,['%d','%d','%d','%d','%d','%s','%s']);
echo 'FIXTURE '.json_encode(['cpt'=>count($posts),'published'=>array_sum($counts),'identifications'=>count($edges),'body_bytes'=>strlen($body),'meta_rows'=>count($meta)]).PHP_EOL;
}
$cases=[
'browse_all'=>[[],true],
'plant_text'=>[['type'=>'pdb_plant','q'=>'Fico'],true],
'quote_relation'=>[['mode'=>'plants_by_passage','q'=>'Passo fixture','status'=>'probabile'],true],
'source_text'=>[['type'=>'pdb_source','q'=>'Fonte fixture'],true],
'no_match'=>[['q'=>'UNMATCHED_987654321'],false]
];
$fail=0;
foreach($cases as $name=>[$state,$expected]){
    for($round=1;$round<=3;$round++){
        wp_cache_flush();
        $queries=[];$hook=static function($sql)use(&$queries){$queries[]=$sql;return $sql;};add_filter('query',$hook,PHP_INT_MAX);
        if(function_exists('memory_reset_peak_usage'))memory_reset_peak_usage();
        $start=hrtime(true);
        $html=PDB_B02_Interface::wordpress($wpdb,'/atlante/',$state);
        $ms=(hrtime(true)-$start)/1000000;$peak=memory_get_peak_usage(true);
        remove_filter('query',$hook,PHP_INT_MAX);
        $writes=count(array_filter($queries,static function($x){return !preg_match('/^\s*SELECT\b/i',$x);}));
        $ok=strpos($html,'role="alert"')===false&&((strpos($html,'pdb-b02-card"')!==false)===$expected)&&$writes===0;
        if(!$ok){
            $fail++;
            if($round===1){
                $req=PDB_B02_Interface::parse($state);
                $result=PDB_B02_Faceted_Provider::run($wpdb,$req);
                $first=$result['items'][0]??null;
                $p=$first?get_post($first['id']):null;
                echo 'DIAGNOSTIC '.json_encode(['case'=>$name,'error'=>$result['error']??null,'total'=>$result['total']??null,'first'=>$first,'permalink'=>$p?get_permalink($p):null,'home'=>home_url('/'),'local'=>$p?PDB_B02_Presentation::local_url(get_permalink($p),home_url('/')):null,'alert'=>strpos($html,'role="alert"')!==false,'html_tail'=>substr($html,-350)],JSON_UNESCAPED_UNICODE).PHP_EOL;
            }
        }
        echo 'BENCH '.json_encode(['case'=>$name,'round'=>$round,'ms'=>round($ms,2),'peak_bytes'=>$peak,'sql'=>count($queries),'nonselect'=>$writes,'pass'=>$ok]).PHP_EOL;
    }
}
echo "BENCH RESULT 15 requests, $fail failed\n";exit($fail?1:0);
