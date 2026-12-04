<?php
/** B02-L04 isolated candidate: no hooks, no endpoint, no activation. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/faceted-provider.php';
require_once __DIR__.'/presentation.php';
final class PDB_B02_Interface {
    const TYPES=['all'=>'Tutto l’Atlante','pdb_plant'=>'Piante','pdb_quote'=>'Passi biblici','pdb_term'=>'Nomi biblici','pdb_medicine'=>'Usi medicinali','pdb_source'=>'Fonti'];
    const MODES=['direct'=>'Ricerca nelle schede','plants_by_passage'=>'Piante per passo biblico','plants_by_term'=>'Piante per nome biblico','plants_by_source'=>'Piante per fonte'];
    const LABELS=['family_id'=>'Famiglia botanica (ID)','nonmedical_use'=>'Menzione di uso non medicinale','book'=>'Libro biblico (etichetta esatta)','book_code'=>'Codice libro','testament'=>'Testamento (etichetta esatta)','testament_group'=>'Gruppo di etichette bibliche','source_type'=>'Tipologia della fonte (esatta)','historical_use'=>'Menzione storica','evidence_level'=>'Livello di evidenza (esatto)','medicine_part'=>'Parte vegetale (esatta)'];
    const GROUPS=['AT'=>'Antico Testamento (etichette AT/OT)','NT'=>'Nuovo Testamento','deuterocanonical'=>'Etichette deuterocanoniche','apocryphal'=>'Tradizione apocrifa'];
    const STATUS=['consolidata'=>'Consolidata','probabile'=>'Probabile','controversa'=>'Controversa'];
    static function parse($input){
        $keys=array_merge(['q','type','mode','status','page'],array_keys(self::LABELS));
        if(!is_array($input)||array_diff(array_keys($input),$keys))return null;
        foreach($input as $v)if(!is_string($v)||strlen($v)>480||!preg_match('//u',$v)||preg_match('/[\x00-\x1f\x7f]/',$v))return null;
        $mode=$input['mode']??'direct';$type=$input['type']??'all';
        if(!isset(self::MODES[$mode],self::TYPES[$type]))return null;
        $page=$input['page']??'1';
        if(!preg_match('/\A[1-9][0-9]{0,5}\z/',$page)||(int)$page>100000)return null;
        $req=['type'=>$type,'query'=>trim($input['q']??''),'page'=>(int)$page,'per'=>12];
        $end=$type;$status=$input['status']??'';
        if($mode!=='direct'){
            if(!in_array($type,['all','pdb_plant'],true))return null;
            $end=['plants_by_passage'=>'pdb_quote','plants_by_term'=>'pdb_term','plants_by_source'=>'pdb_source'][$mode];
            $scope=['plants_by_passage'=>'quote_id','plants_by_term'=>'term_id','plants_by_source'=>'source_id'][$mode];
            $req+=['kind'=>'identifications','filters'=>[],'target'=>'plant_id','text_scope'=>$scope];
            $req['type']='pdb_plant';
            if($status!==''){if(!isset(self::STATUS[$status]))return null;$req['filters']['status']=$status;}
        }elseif($status!=='')return null;
        foreach(self::LABELS as $k=>$label){
            $v=trim($input[$k]??'');if($v==='')continue;
            $def=PDB_B02_Faceted::FACETS[$k];
            if($mode==='direct'){$scope='target';if($def[0]!==$end)return null;}
            elseif($def[0]==='pdb_plant')$scope='target';
            elseif($def[0]===$end)$scope=$req['text_scope'];
            else return null;
            if($k==='family_id'){$v=PDB_B02_Relations::id($v);if(!$v)return null;}
            $req['facets'][$scope][$k]=$v;
        }
        return PDB_B02_Faceted::validate($req);
    }
    static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
    static function path($p){return PDB_B02_Presentation::path($p);}
    static function url($path,$state,$page,$route=[]){unset($state['page']);$state=array_filter($state,static function($v){return is_string($v)&&$v!=='';});$state['page']=(string)$page;return $path.'?'.http_build_query($route+['pdb_search'=>$state],'','&',PHP_QUERY_RFC3986);}
    static function select($key,$label,$values,$state){
        $h='<label class="pdb-b02-field"><span>'.self::e($label).'</span><select name="pdb_search['.self::e($key).']">';
        foreach($values as $v=>$name)$h.='<option value="'.self::e($v).'"'.(($state[$key]??'')===(string)$v?' selected':'').'>'.self::e($name).'</option>';
        return $h.'</select></label>';
    }
    static function field($key,$label,$state){
        return '<label class="pdb-b02-field"><span>'.self::e($label).'</span><input name="pdb_search['.self::e($key).']" maxlength="160" value="'.self::e(is_string($state[$key]??null)?$state[$key]:'').'"></label>';
    }
    static function match_label($match){
        $labels=['browse'=>'Consultazione','primary_reference_overlap'=>'Riferimento biblico corrispondente','body_mention'=>'Menzione nel testo','excerpt_mention'=>'Menzione nel sommario','title_exact'=>'Titolo corrispondente','title_folded'=>'Titolo corrispondente (ricerca normalizzata)','title_mention'=>'Menzione nel titolo'];
        if(isset($labels[$match]))return $labels[$match];
        if(in_array($match,['lexicon_reference_pertinence_unverified','lexicon_title_pertinence_unverified'],true))return 'Codice lessicale corrispondente; pertinenza da verificare';
        if(strpos($match,'lexicon_')===0)return 'Pertinenza lessicale da verificare';
        $fields=['pdb_scientific_name'=>'Nome scientifico','pdb_vernacular_names'=>'Nome comune','pdb_original_script'=>'Grafia originale','pdb_transliteration'=>'Traslitterazione','pdb_reference_label'=>'Riferimento biblico','pdb_title_full'=>'Titolo bibliografico','pdb_doi'=>'DOI','pdb_isbn'=>'ISBN','pdb_scientific_synonyms'=>'Sinonimi documentati','pdb_variants'=>'Varianti documentate','pdb_gloss'=>'Glossa','pdb_authors'=>'Autori'];
        foreach($fields as $key=>$label){
            if($match===$key.'_exact')return $label.': corrispondenza';
            if($match===$key.'_folded')return $label.': ricerca normalizzata';
            if(in_array($match,[$key.'_mention',$key.'_documented_mention'],true))return $label.': menzione';
        }
        return 'Corrispondenza nella ricerca';
    }
    static function render($path,$state,$result,$resolve,$families=[],$evidence=[],$route=[],$landing=false,$counts=[],$paths=[]){
        if(!self::path($path)||!is_array($state)||!is_callable($resolve))return '';
        $req=self::parse($state);$safe=$req===null?[]:$state;
        $hidden='';foreach($route as $k=>$v)$hidden.='<input type="hidden" name="'.self::e($k).'" value="'.self::e($v).'">';
        $reset=$path.($route?'?'.http_build_query($route,'','&',PHP_QUERY_RFC3986):'');
        $h='<section class="pdb-b02'.($landing?' pdb-b02-landing':'').'" aria-label="Consultazione dell’Atlante">';
        $h.='<header class="pdb-b02-hero"><p class="pdb-b02-kicker">Botanica · Filologia · Storia</p><h1>'.($landing?'Alla scoperta delle piante della Bibbia':'Esplora l’Atlante').'</h1><p>Specie botaniche, Sacre Scritture, lingue antiche e fonti scientifiche.</p></header>';
        $h.='<form class="pdb-b02-form" method="get" action="'.self::e($path).'">'.$hidden.'<label class="pdb-b02-field pdb-b02-search"><span>Cerca nell’Atlante</span><input type="search" name="pdb_search[q]" maxlength="160" placeholder="Pianta, versetto, nome antico o fonte…" value="'.self::e($safe['q']??'').'" dir="auto"></label>';
        $h.='<details class="pdb-b02-options"'.(!$landing?' open':'').'><summary>Ambito e percorso di ricerca</summary><div class="pdb-b02-grid">'.self::select('type','Tipo di scheda',self::TYPES,$safe+['type'=>'all']).self::select('mode','Percorso di ricerca',self::MODES,$safe+['mode'=>'direct']).'</div></details>';
        $h.='<details'.(count(array_intersect_key(array_filter($safe,static function($v){return $v!=='';}),self::LABELS+['status'=>'']))>0?' open':'').'><summary>Filtri avanzati</summary><p>Per i filtri di una scheda scegli il tipo corrispondente; nei percorsi collegati il testo cerca nel passo, nome o fonte scelti. Per cercare solo le piante di una famiglia, scegli Piante e seleziona Famiglia botanica; la ricerca libera include anche le menzioni. Lascia vuoti i filtri non pertinenti. Cambiando percorso o tipo, i filtri non applicabili vengono esclusi (con JavaScript attivo).</p><div class="pdb-b02-grid">';
        $h.=self::select('status','Stato della singola identificazione',[''=>'Qualsiasi']+self::STATUS,$safe);
        foreach(self::LABELS as $k=>$label){
            if($k==='testament_group')$h.=self::select($k,$label,[''=>'Qualsiasi']+self::GROUPS,$safe);
            elseif($k==='family_id'&&is_array($families)&&$families&&(($safe[$k]??'')===''||isset($families[$safe[$k]])))$h.=self::select($k,'Famiglia botanica',[''=>'Qualsiasi']+$families,$safe);
            else $h.=self::field($k,$label,$safe);
        }
        $h.='</div><p>I livelli di evidenza sono classificazioni registrate, non attestazioni automatiche di efficacia clinica. Le menzioni storiche non attestano efficacia clinica; le etichette bibliche non ridefiniscono il canone.</p></details><div class="pdb-b02-actions"><button type="submit">Cerca</button><a href="'.self::e($reset).'">Azzera filtri</a></div></form>';
        if($landing){
            $sections=['pdb_plant'=>['Piante','Specie e famiglie','✿'],'pdb_quote'=>['Bibbia','Passi delle Scritture','▤'],'pdb_term'=>['Nomi antichi','Ebraico, greco e altre lingue','א'],'pdb_medicine'=>['Medicina storica','Usi documentati, non terapie','♧'],'pdb_source'=>['Bibliografia','Fonti e studi scientifici','▥']];
            $h.='<nav class="pdb-b02-sections" aria-label="Sezioni dell’Atlante">';
            foreach($sections as $type=>$section){
                $h.='<a class="pdb-b02-section-link" href="'.self::e(self::url($path,['type'=>$type],1,$route)).'"><span class="pdb-b02-section-icon" aria-hidden="true">'.self::e($section[2]).'</span><span><strong>'.self::e($section[0]).'</strong><small>'.self::e($section[1]).'</small>'.(isset($counts[$type])?'<span class="pdb-b02-count">'.self::e(number_format($counts[$type],0,',','.')).($counts[$type]===1?' scheda':' schede').'</span>':'').'</span><span aria-hidden="true">›</span></a>';
            }
            $h.='</nav>';
            // Landing results are deliberately botanical, not a mixed search.
            $req=self::parse(['type'=>'pdb_plant']);
        }
        if($req===null||!is_array($result)||isset($result['error']))return $h.'<p role="alert">Ricerca non disponibile o filtri incompatibili. Controlla i filtri e riprova.</p></section>';
        foreach(['total','page','pages'] as $k)if(!isset($result[$k])||!is_int($result[$k])||$result[$k]<0)return $h.'<p role="alert">Risposta non disponibile.</p></section>';
        if(!isset($result['items'])||!is_array($result['items'])||count($result['items'])>12||$result['page']!==$req['page'])return $h.'<p role="alert">Risposta non disponibile.</p></section>';
        // Resolve every result before rendering; any drift fails closed, not a misleading partial count.
        $cards=[];$illustrated=[];foreach($result['items'] as $item){
            $id=$item['id']??null;$type=$item['type']??null;
            if(!is_int($id)||$id<1||!is_string($type)||!isset(self::TYPES[$type])||$type==='all')return $h.'<p role="alert">Risultati cambiati. Riprova.</p></section>';
            $row=$resolve($id,$type);
            if(!is_array($row)||($row['type']??null)!==$type||($row['status']??null)!=='publish'||($row['password']??null)!==''||!is_string($row['title']??null)||!self::path($row['path']??null))return $h.'<p role="alert">Risultati cambiati. Riprova.</p></section>';
            $match=$item['match']??'';$why=self::match_label((string)$match);
            $image='';
            $img=$row['image']??null;
            if($type==='pdb_plant'&&is_array($img)&&self::path($img['path']??null)&&is_int($img['width']??null)&&is_int($img['height']??null)&&$img['width']>0&&$img['height']>0){
                $image='<figure class="pdb-b02-plate"><img src="'.self::e($img['path']).'" width="'.$img['width'].'" height="'.$img['height'].'" alt="'.self::e($img['alt']??'').'" loading="lazy" decoding="async"></figure>';
            }
            $details='';
            foreach($row['details']??[] as $d){
                if(!is_string($d['label']??null)||!is_string($d['value']??null))continue;
                if($type==='pdb_plant'&&$d['label']==='Nome scientifico'&&$d['value']!==''&&preg_match('/(?<![\p{L}\p{N}])'.preg_quote($d['value'],'/').'(?![\p{L}\p{N}])/iu',$row['title'])===1)continue;
                $value=self::e($d['value']);
                if(!empty($d['italic']))$value='<i>'.$value.'</i>';
                if(!empty($d['bidi']))$value='<bdi dir="auto">'.$value.'</bdi>';
                $details.='<div><dt>'.self::e($d['label']).'</dt><dd>'.$value.'</dd></div>';
            }
            $documentary='';
            if(!empty($item['evidence'])){
                $n=count($item['evidence']);
                $documentary='<p class="pdb-b02-evidence-note">'.$n.($n===1?' identificazione documentata corrispondente; non indica certezza globale.':' identificazioni documentate corrispondenti; non indicano certezza globale.').'</p>';
                if(isset($evidence[$id])){
                    if(count($evidence[$id])!==count($item['evidence']))return $h.'<p role="alert">Evidenze cambiate. Riprova.</p></section>';
                    $statuses=[];foreach($evidence[$id] as $entry){if(!isset(self::STATUS[$entry['status']??'']))return $h.'<p role="alert">Evidenze cambiate. Riprova.</p></section>';$statuses[$entry['status']]=true;}
                    $labels=[];foreach(self::STATUS as $status=>$label)if(isset($statuses[$status]))$labels[]=$label;
                    $documentary.='<p class="pdb-b02-status-summary"><strong>Stato delle identificazioni corrispondenti:</strong> '.self::e(implode(' · ',$labels)).'</p>';
                    $documentary.='<details class="pdb-b02-evidence"><summary>Identificazioni e fonti</summary><ol>';
                    foreach($evidence[$id] as $entry){
                        $documentary.='<li><strong>'.self::e(self::STATUS[$entry['status']]??'').'</strong>';
                        foreach($entry['links'] as $link){
                            if(!self::path($link['path']??null))return $h.'<p role="alert">Evidenze cambiate. Riprova.</p></section>';
                            $documentary.='<div><span>'.self::e(self::TYPES[$link['type']]??'').': </span><a href="'.self::e($link['path']).'">'.self::e($link['title']).'</a></div>';
                        }
                        if($entry['locator']!=='')$documentary.='<div>Localizzatore nella fonte: '.self::e($entry['locator']).'</div>';
                        $documentary.='</li>';
                    }
                    $documentary.='</ol></details>';
                }
            }
            $card='<article class="pdb-b02-card" data-type="'.self::e($type).'">'.$image.'<div class="pdb-b02-card-body"><p class="pdb-b02-kicker">'.self::e(self::TYPES[$type]).'</p><h3><a href="'.self::e($row['path']).'">'.self::e($row['title']).'</a></h3>'.($details!==''?'<dl class="pdb-b02-data">'.$details.'</dl>':'').($match==='browse'?'':'<p class="pdb-b02-match">'.self::e($why).'</p>').$documentary.'<a class="pdb-b02-open" href="'.self::e($row['path']).'" aria-label="'.self::e('Consulta: '.$row['title']).'">Consulta la scheda <span aria-hidden="true">›</span></a></div></article>';
            if($landing&&$image!=='')$illustrated[]=$card;else $cards[]=$card;
        }
        if($landing)$cards=array_merge($illustrated,$cards);
        $nav='';
        if(!$landing&&($result['pages']>1||$result['page']>1)){
            $nav='<nav class="pdb-b02-pages" aria-label="Pagine dei risultati">';
            if($result['page']>1)$nav.='<a href="'.self::e(self::url($path,$safe,1,$route)).'">Prima</a><a href="'.self::e(self::url($path,$safe,$result['page']-1,$route)).'">Precedente</a>';
            $nav.='<span>Pagina '.self::e($result['page']).' di '.self::e($result['pages']).'</span>';
            if($result['page']<$result['pages'])$nav.='<a href="'.self::e(self::url($path,$safe,$result['page']+1,$route)).'">Successiva</a>';
            $nav.='</nav>';
        }
        $h.='<div class="pdb-b02-results-panel"><div class="pdb-b02-results-head"><h2 class="pdb-b02-results">'.($landing?'Esplora le specie':self::e($result['total']).($result['total']===1?' risultato':' risultati')).'</h2>';
        if($landing)$h.='<a href="'.self::e(self::url($path,['type'=>'pdb_plant'],1,$route)).'">Tutte le piante ›</a>';
        $h.='</div>'.$nav;
        if(!$cards)$h.='<p class="pdb-b02-empty">'.($result['total']?'Nessun risultato in questa pagina. Torna alla prima pagina.':'Nessuna corrispondenza. Prova a ridurre i filtri o cambiare il testo.').'</p>';
        else $h.='<div class="pdb-b02-cards">'.implode('', $landing?array_slice($cards,0,6):$cards).'</div>';
        $h.=str_replace('aria-label="Pagine dei risultati"','aria-label="Paginazione in fondo ai risultati"',$nav).'</div>';
        if($landing&&$paths){
            $h.='<section class="pdb-b02-paths" aria-labelledby="pdb-b02-paths-title"><div class="pdb-b02-paths-head"><h2 id="pdb-b02-paths-title">Percorsi tematici</h2><p>Approfondisci le relazioni fra botanica, storia e Scritture.</p></div><div class="pdb-b02-path-grid">';
            $index='';
            foreach($paths as $link){
                if(!self::path($link['path']??null)||!is_string($link['title']??null))continue;
                if(!empty($link['index'])){$index='<a class="pdb-b02-path-index" href="'.self::e($link['path']).'">Tutti i percorsi tematici <span aria-hidden="true">›</span></a>';continue;}
                $img=$link['image']??null;$cover='';
                if(is_array($img)&&self::path($img['path']??null)&&is_int($img['width']??null)&&is_int($img['height']??null)&&$img['width']>0&&$img['height']>0){
                    $cover='<figure class="pdb-b02-path-cover"><img src="'.self::e($img['path']).'" width="'.$img['width'].'" height="'.$img['height'].'" alt="'.self::e($img['alt']??'').'" loading="lazy" decoding="async"></figure>';
                }
                $h.='<article class="pdb-b02-path-card'.($cover!==''?' has-cover':'').'"><a href="'.self::e($link['path']).'">'.$cover.'<div class="pdb-b02-path-body"><h3>'.self::e($link['title']).'</h3>';
                if(!empty($link['description'])&&is_string($link['description']))$h.='<p>'.self::e($link['description']).'</p>';
                $h.='<span class="pdb-b02-path-cta">Leggi il percorso <span aria-hidden="true">›</span></span></div></a></article>';
            }
            $h.='</div>'.$index.'</section>';
        }
        return $h.'</section>';
    }
    // Integration seam only. Caller must supply a trusted local page path, unslashed
    // namespaced GET state, and an approved invocation context; never auto-run.
    static function wordpress($db,$path,$state,$route=[],$public_landing=false){
        $landing=($route!==[]||$public_landing===true)&&$state===[];
        $counts=[];$paths=[];
        if($landing){
            $types=array_keys(self::TYPES);array_shift($types);
            $marks=implode(',',array_fill(0,count($types),'%s'));
            try{foreach(PDB_B02_WordPress_Provider::read($db,"SELECT post_type,COUNT(*) AS n FROM {$db->posts} WHERE post_status='publish' AND post_password='' AND post_type IN ($marks) GROUP BY post_type",$types) as $row){if(in_array($row['post_type'],$types,true))$counts[$row['post_type']]=(int)$row['n'];}}catch(RuntimeException $e){$counts=[];}
        }
        $fingerprint=null;
        $req=self::parse($landing?['type'=>'pdb_plant']:$state);$result=$req===null?['error'=>'invalid']:PDB_B02_Faceted_Provider::run($db,$req,$fingerprint);
        if($landing&&!isset($result['error'])){
            // Editorial entry points validated against live public records and existing images.
            // These do not modify any search ranking or scientific relationship.
            $featured=[];
            foreach([129,152,143] as $id){
                $p=PDB_B02_Presentation::public_post($id,'pdb_plant');
                if($p&&PDB_B02_Presentation::image($id))$featured[$id]=['id'=>$id,'type'=>'pdb_plant','match'=>'browse','evidence'=>[],'evidence_matches'=>[]];
            }
            foreach($result['items'] as $item)if(!isset($featured[$item['id']]))$featured[$item['id']]=$item;
            $result['items']=array_slice(array_values($featured),0,12);
            $hubs=[778=>'Sette specie della Terra Promessa',8770=>'Le quattro specie di Sukkot',8771=>'Cereali e legumi',8772=>'Spezie, aromi e resine',8773=>'Alberi da frutto',8774=>'Identificazioni controverse',8775=>'Nomi e lingue antiche',8776=>'Medicina storica',8767=>'Tutti i percorsi tematici'];
            foreach($hubs as $id=>$title){
                $p=PDB_B02_Presentation::public_post($id,'page');
                if(!$p||($url=PDB_B02_Presentation::local_url(get_permalink($p),home_url('/')))===null)continue;
                $paths[]=['title'=>$title,'path'=>$url,'description'=>PDB_B02_Search::clean($p->post_excerpt),'image'=>$id===8767?null:PDB_B02_Presentation::image($id,'page'),'index'=>$id===8767];
            }
        }
        $families=[];$terms=get_terms(['taxonomy'=>'pdb_family','hide_empty'=>true,'number'=>500]);
        if(is_array($terms))foreach($terms as $term)if(isset($term->term_id,$term->name)&&is_string($term->name))$families[(int)$term->term_id]=$term->name;
        $evidence=[];$resolved=[];
        if($req!==null&&!isset($result['error'])){
            try{
                $evidence=PDB_B02_Presentation::evidence($db,$req,$result);
                $ids=array_column($result['items'],'id');
                if($ids&&function_exists('_prime_post_caches'))_prime_post_caches($ids,false,true);
                foreach($result['items'] as $item){
                    $id=$item['id'];$type=$item['type'];$p=PDB_B02_Presentation::public_post($id,$type);
                    if(!$p)throw new RuntimeException('post_changed');
                    $url=PDB_B02_Presentation::local_url(get_permalink($p),home_url('/'));
                    if($url===null)throw new RuntimeException('permalink_invalid');
                    $resolved[$id]=['type'=>$type,'status'=>$p->post_status,'password'=>$p->post_password,'title'=>PDB_B02_Search::clean($p->post_title),'path'=>$url,'details'=>PDB_B02_Presentation::details($id,$type),'image'=>$type==='pdb_plant'?PDB_B02_Presentation::image($id):null];
                }
                // Re-read the entire original scope after hydration, not just the returned page.
                // The initial double snapshot was already verified by run(); no atomicity guarantee.
                if(($req['kind']??null)!==null&&!PDB_B02_Faceted_Provider::unchanged($db,$req,$fingerprint))throw new RuntimeException('result_changed');
            }catch(RuntimeException $e){$result=['error'=>'presentation_changed'];$resolved=[];$evidence=[];}
        }
        return self::render($path,$state,$result,static function($id,$type)use($resolved){
            return $resolved[$id]??null;
        },$families,$evidence,$route,$landing,$counts,$paths);
    }
}
