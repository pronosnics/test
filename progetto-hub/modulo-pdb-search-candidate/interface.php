<?php
/** B02-L04 isolated candidate: no hooks, no endpoint, no activation. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/faceted-provider.php';
require_once __DIR__.'/presentation.php';
final class PDB_B02_Interface {
    const TYPES=['all'=>'Tutto l’Atlante','pdb_plant'=>'Piante','pdb_quote'=>'Passi biblici','pdb_term'=>'Nomi biblici','pdb_medicine'=>'Usi medicinali','pdb_source'=>'Fonti'];
    const MODES=['direct'=>'Ricerca nelle schede','plants_by_passage'=>'Piante nei passi biblici','plants_by_term'=>'Piante associate ai nomi biblici','plants_by_source'=>'Piante nelle fonti delle identificazioni'];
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
    static function render($path,$state,$result,$resolve,$families=[],$evidence=[],$route=[]){
        if(!self::path($path)||!is_array($state)||!is_callable($resolve))return '';
        $req=self::parse($state);$safe=$req===null?[]:$state;
        $hidden='';foreach($route as $k=>$v)$hidden.='<input type="hidden" name="'.self::e($k).'" value="'.self::e($v).'">';
        $reset=$path.($route?'?'.http_build_query($route,'','&',PHP_QUERY_RFC3986):'');
        $h='<section class="pdb-b02" aria-label="Consultazione dell’Atlante"><header class="pdb-b02-hero"><p class="pdb-b02-kicker">Erbario biblico · Atlante</p><h2>Esplora le piante della Bibbia</h2><p>Cerca specie, passi, nomi biblici, usi medicinali e fonti documentarie.</p></header>';
        $h.='<form class="pdb-b02-form" method="get" action="'.self::e($path).'">'.$hidden.self::field('q','Cerca nell’Atlante',$safe);
        $h.='<div class="pdb-b02-grid">'.self::select('type','Tipo di scheda',self::TYPES,$safe+['type'=>'all']).self::select('mode','Percorso di ricerca',self::MODES,$safe+['mode'=>'direct']).'</div>';
        $h.='<details'.(count(array_intersect_key(array_filter($safe,static function($v){return $v!=='';}),self::LABELS+['status'=>'']))>0?' open':'').'><summary>Filtri avanzati</summary><p>Per i filtri di una scheda scegli il tipo corrispondente; nei percorsi collegati il testo cerca nel passo, nome o fonte scelti. Lascia vuoti i filtri non pertinenti. Cambiando percorso o tipo, i filtri non applicabili vengono esclusi (con JavaScript attivo).</p><div class="pdb-b02-grid">';
        $h.=self::select('status','Stato della singola identificazione',[''=>'Qualsiasi']+self::STATUS,$safe);
        foreach(self::LABELS as $k=>$label){
            if($k==='testament_group')$h.=self::select($k,$label,[''=>'Qualsiasi']+self::GROUPS,$safe);
            elseif($k==='family_id'&&is_array($families)&&$families&&(($safe[$k]??'')===''||isset($families[$safe[$k]])))$h.=self::select($k,'Famiglia botanica',[''=>'Qualsiasi']+$families,$safe);
            else $h.=self::field($k,$label,$safe);
        }
        $h.='</div><p>Le menzioni storiche non attestano efficacia clinica; le etichette bibliche non ridefiniscono il canone.</p></details><div class="pdb-b02-actions"><button type="submit">Cerca</button><a href="'.self::e($reset).'">Azzera filtri</a></div></form>';
        if($req===null||!is_array($result)||isset($result['error']))return $h.'<p role="alert">Ricerca non disponibile o filtri incompatibili. Controlla i filtri e riprova.</p></section>';
        foreach(['total','page','pages'] as $k)if(!isset($result[$k])||!is_int($result[$k])||$result[$k]<0)return $h.'<p role="alert">Risposta non disponibile.</p></section>';
        if(!isset($result['items'])||!is_array($result['items'])||count($result['items'])>12||$result['page']!==$req['page'])return $h.'<p role="alert">Risposta non disponibile.</p></section>';
        // Resolve every result before rendering; any drift fails closed, not a misleading partial count.
        $cards=[];foreach($result['items'] as $item){
            $id=$item['id']??null;$type=$item['type']??null;
            if(!is_int($id)||$id<1||!is_string($type)||!isset(self::TYPES[$type])||$type==='all')return $h.'<p role="alert">Risultati cambiati. Riprova.</p></section>';
            $row=$resolve($id,$type);
            if(!is_array($row)||($row['type']??null)!==$type||($row['status']??null)!=='publish'||($row['password']??null)!==''||!is_string($row['title']??null)||!self::path($row['path']??null))return $h.'<p role="alert">Risultati cambiati. Riprova.</p></section>';
            $match=$item['match']??'';$why=$match==='browse'?'Consultazione':($match==='primary_reference_overlap'?'Riferimento biblico corrispondente':(strpos((string)$match,'lexicon_')===0?'Pertinenza lessicale da verificare':($match==='body_mention'?'Menzione nel testo':'Corrispondenza nella ricerca')));
            $image='';
            $img=$row['image']??null;
            if($type==='pdb_plant'&&is_array($img)&&self::path($img['path']??null)&&is_int($img['width']??null)&&is_int($img['height']??null)&&$img['width']>0&&$img['height']>0){
                $image='<figure class="pdb-b02-plate"><img src="'.self::e($img['path']).'" width="'.$img['width'].'" height="'.$img['height'].'" alt="'.self::e($img['alt']??'').'" loading="lazy" decoding="async"></figure>';
            }
            $details='';
            foreach($row['details']??[] as $d){
                if(!is_string($d['label']??null)||!is_string($d['value']??null))continue;
                $value=self::e($d['value']);
                if(!empty($d['italic']))$value='<i>'.$value.'</i>';
                if(!empty($d['bidi']))$value='<bdi dir="auto">'.$value.'</bdi>';
                $details.='<div><dt>'.self::e($d['label']).'</dt><dd>'.$value.'</dd></div>';
            }
            $documentary='';
            if(!empty($item['evidence'])){
                $documentary='<p class="pdb-b02-evidence-note">'.count($item['evidence']).' identificazioni documentate corrispondenti; non indicano certezza globale.</p>';
                if(isset($evidence[$id])){
                    if(count($evidence[$id])!==count($item['evidence']))return $h.'<p role="alert">Evidenze cambiate. Riprova.</p></section>';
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
            $cards[]='<article class="pdb-b02-card">'.$image.'<p class="pdb-b02-kicker">'.self::e(self::TYPES[$type]).'</p><h3><a href="'.self::e($row['path']).'">'.self::e($row['title']).'</a></h3>'.($details!==''?'<dl class="pdb-b02-data">'.$details.'</dl>':'').'<p class="pdb-b02-match">'.self::e($why).'</p>'.$documentary.'</article>';
        }
        $h.='<h2 class="pdb-b02-results">'.self::e($result['total']).' risultati</h2>';
        if(!$cards)$h.='<p>'.($result['total']?'Nessun risultato in questa pagina. Torna alla prima pagina.':'Nessuna corrispondenza. Prova a ridurre i filtri o cambiare il testo.').'</p>';
        else $h.='<div class="pdb-b02-cards">'.implode('',$cards).'</div>';
        if($result['pages']>1||$result['page']>1){$h.='<nav class="pdb-b02-pages" aria-label="Pagine dei risultati">';
            if($result['page']>1)$h.='<a href="'.self::e(self::url($path,$safe,1,$route)).'">Prima</a><a href="'.self::e(self::url($path,$safe,$result['page']-1,$route)).'">Precedente</a>';
            $h.='<span>Pagina '.self::e($result['page']).' di '.self::e($result['pages']).'</span>';
            if($result['page']<$result['pages'])$h.='<a href="'.self::e(self::url($path,$safe,$result['page']+1,$route)).'">Successiva</a>';
            $h.='</nav>';
        }
        return $h.'</section>';
    }
    // Integration seam only. Caller must supply a trusted local page path, unslashed
    // namespaced GET state, and an approved invocation context; never auto-run.
    static function wordpress($db,$path,$state,$route=[]){
        $req=self::parse($state);$result=$req===null?['error'=>'invalid']:PDB_B02_Faceted_Provider::run($db,$req);
        $families=[];$terms=get_terms(['taxonomy'=>'pdb_family','hide_empty'=>true,'number'=>500]);
        if(is_array($terms))foreach($terms as $term)if(isset($term->term_id,$term->name)&&is_string($term->name))$families[(int)$term->term_id]=$term->name;
        $evidence=[];$resolved=[];
        if($req!==null&&!isset($result['error'])){
            try{
                $evidence=PDB_B02_Presentation::evidence($db,$req,$result);
                foreach($result['items'] as $item){
                    $id=$item['id'];$type=$item['type'];$p=PDB_B02_Presentation::public_post($id,$type);
                    if(!$p)throw new RuntimeException('post_changed');
                    $url=PDB_B02_Presentation::local_url(get_permalink($p),home_url('/'));
                    if($url===null)throw new RuntimeException('permalink_invalid');
                    $resolved[$id]=['type'=>$type,'status'=>$p->post_status,'password'=>$p->post_password,'title'=>PDB_B02_Search::clean($p->post_title),'path'=>$url,'details'=>PDB_B02_Presentation::details($id,$type),'image'=>$type==='pdb_plant'?PDB_B02_Presentation::image($id):null];
                }
                // Compare the entire returned page after hydration; no guarantee of atomicity.
                if(($req['kind']??null)!==null&&PDB_B02_Faceted_Provider::run($db,$req)!==$result)throw new RuntimeException('result_changed');
            }catch(RuntimeException $e){$result=['error'=>'presentation_changed'];$resolved=[];$evidence=[];}
        }
        return self::render($path,$state,$result,static function($id,$type)use($resolved){
            return $resolved[$id]??null;
        },$families,$evidence,$route);
    }
}
