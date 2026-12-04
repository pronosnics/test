<?php
/** L04b: existing metadata, public images and row-specific evidence. No hooks or writes. */
if (!defined('ABSPATH')) exit;
final class PDB_B02_Presentation {
    static function local_url($url,$home){
        if(!is_string($url)||!is_string($home))return null;
        $a=parse_url($url);$b=parse_url($home);
        if(!is_array($a)||!is_array($b)||!in_array($a['scheme']??null,['http','https'],true)||($a['scheme']??null)!==($b['scheme']??null)||($a['host']??null)!==($b['host']??null)||($a['port']??null)!==($b['port']??null)||isset($a['user'])||isset($a['pass'])||isset($a['query'])||isset($a['fragment']))return null;
        $p=$a['path']??'';
        return self::path($p)?$p:null;
    }
    static function path($p){
        if(!is_string($p)||strlen($p)>2048||!preg_match('~\A/(?!/)[A-Za-z0-9/_%.-]*\z~D',$p)||preg_match('/%(?![0-9a-f]{2})/i',$p)||preg_match('/%(?:2f|5c|25|3f|23|00)/i',$p))return false;
        $d=rawurldecode($p);
        return preg_match('//u',$d)&&!preg_match('~[\x00-\x20\x7f\\\\]|(?:^|/)\.\.?(?:/|$)~',$d);
    }
    static function meta($id,$key){
        $v=get_post_meta($id,$key,false);
        if(!is_array($v)||count($v)!==1||!is_scalar($v[0]))return '';
        $s=(string)$v[0];return strlen($s)<=4096?PDB_B02_Search::clean($s):'';
    }
    static function public_post($id,$type){
        $p=get_post($id);
        return $p&&$p->post_type===$type&&$p->post_status==='publish'&&$p->post_password===''?$p:null;
    }
    static function image($id,$type='pdb_plant'){
        if(!in_array($type,['pdb_plant','page'],true)||!self::public_post($id,$type))return null;
        $aid=(int)get_post_thumbnail_id($id);
        if(!$aid)return null;
        $a=get_post($aid);
        if(!$a||$a->post_type!=='attachment'||$a->post_password!==''||!in_array($a->post_status,['inherit','publish'],true)||!in_array($a->post_mime_type,['image/jpeg','image/png','image/webp','image/avif'],true))return null;
        if($a->post_parent&&!self::public_post((int)$a->post_parent,$type))return null;
        $img=wp_get_attachment_image_src($aid,$type==='page'?'medium_large':'medium');
        if(!is_array($img)||!isset($img[0],$img[1],$img[2])||$img[1]<1||$img[2]<1||$img[1]>10000||$img[2]>10000)return null;
        $path=self::local_url($img[0],home_url('/'));if($path===null)return null;
        return ['path'=>$path,'width'=>(int)$img[1],'height'=>(int)$img[2],'alt'=>self::meta($aid,'_wp_attachment_image_alt')];
    }
    // Presentation only; retain unknown values and all stored metadata.
    static function display_value($key,$v){
        if($key==='pdb_year'&&$v==='0')return '';
        $maps=[
          'pdb_evidence_level'=>['traditional'=>'Tradizionale (traditional)','established'=>'Consolidato (established)'],
          'pdb_language'=>['he'=>'Ebraico','heb'=>'Ebraico','hebrew'=>'Ebraico','hbo'=>'Ebraico biblico','grc'=>'Greco antico','el'=>'Greco','arc'=>'Aramaico'],
          'pdb_source_type'=>['book'=>'Libro','books'=>'Libri','database'=>'Banca dati','website'=>'Risorsa web','web'=>'Risorsa web','sito_web'=>'Sito web','article'=>'Articolo','journal_article'=>'Articolo di rivista','research_article'=>'Articolo di ricerca','journal'=>'Rivista','institutional_monograph'=>'Monografia istituzionale','biblical_translation'=>'Traduzione biblica','government_guidance'=>'Indicazioni governative','lexicon'=>'Lessico','scientific_review'=>'Rassegna scientifica','review'=>'Rassegna','botanical_reference'=>'Riferimento botanico','biblical_text'=>'Testo biblico','scientific_opinion'=>'Parere scientifico','regulatory_information'=>'Informazioni regolatorie','lexical_study'=>'Studio lessicale','reference'=>'Riferimento','official'=>'Fonte ufficiale','flora'=>'Flora','institutional'=>'Fonte istituzionale','report'=>'Rapporto','monograph'=>'Monografia','guideline'=>'Linea guida','scientific_reference'=>'Riferimento scientifico','regulatory'=>'Fonte regolatoria','pharmacopoeia'=>'Farmacopea','ancient_text'=>'Testo antico','scientific'=>'Fonte scientifica','historical'=>'Fonte storica','chapter'=>'Capitolo','primary_source'=>'Fonte primaria','scheda_tecnica'=>'Scheda tecnica']
        ];
        return $maps[$key][$v]??$v;
    }
    static function details($id,$type){
        $fields=[
          'pdb_plant'=>['pdb_scientific_name'=>'Nome scientifico'],
          'pdb_quote'=>['pdb_reference_label'=>'Riferimento','pdb_translation_name'=>'Traduzione'],
          'pdb_term'=>['pdb_original_script'=>'Grafia originale','pdb_transliteration'=>'Traslitterazione','pdb_language'=>'Lingua'],
          'pdb_medicine'=>['pdb_part'=>'Parte vegetale','pdb_evidence_level'=>'Livello di evidenza registrato'],
          'pdb_source'=>['pdb_authors'=>'Autori','pdb_year'=>'Anno','pdb_source_type'=>'Tipo di fonte']
        ];
        $out=[];foreach($fields[$type]??[] as $key=>$label){$v=self::display_value($key,self::meta($id,$key));if($v!=='')$out[]=['label'=>$label,'value'=>$v,'italic'=>$key==='pdb_scientific_name','bidi'=>$key==='pdb_original_script'];}
        return $out;
    }
    // Read only exact eligible relation IDs from the result page. Do not invent
    // relations by traversal, and do not display unbounded explanation text.
    static function evidence($db,$req,$result){
        if(($req['kind']??null)!=='identifications')return [];
        $wanted=[];$cap=240;
        foreach($result['items'] as $item){
            foreach($item['evidence_matches'] as $m){
                $rid=PDB_B02_Relations::id($m['relation_id']??null);
                $mid=PDB_B02_Relations::id($m['matched_endpoint_id']??null);
                if(!$rid||!$mid||isset($wanted[$rid])||count($wanted)>=$cap)throw new RuntimeException('evidence_cap_or_duplicate');
                $wanted[$rid]=['plant'=>$item['id'],'matched'=>$mid];
            }
            if(count($item['evidence_matches'])!==count($item['evidence']))throw new RuntimeException('evidence_mismatch');
        }
        if(!$wanted)return [];
        if(!preg_match('/\A[A-Za-z0-9_]+\z/',$db->prefix))throw new RuntimeException('prefix');
        $ids=array_keys($wanted);$marks=implode(',',array_fill(0,count($ids),'%d'));
        $sql="SELECT id,plant_id,quote_id,term_id,source_id,status,source_locator FROM {$db->prefix}pdb_identifications WHERE id IN ($marks) ORDER BY id";
        $rows=PDB_B02_WordPress_Provider::read($db,$sql,$ids);
        if(count($rows)!==count($ids))throw new RuntimeException('evidence_changed');
        // Prime only IDs referenced by the bounded evidence page; eligibility still checked below.
        $prime=[];foreach($rows as $raw)foreach(PDB_B02_Relations::FIELDS as $key=>$type){$id=(int)($raw[$key]??0);if($id>0)$prime[$id]=$id;}
        if($prime&&function_exists('_prime_post_caches'))_prime_post_caches(array_values($prime),false,false);
        $out=[];
        foreach($rows as $raw){
            $rid=(int)$raw['id'];$w=$wanted[$rid]??null;
            if(!$w||(int)$raw['plant_id']!==$w['plant']||!in_array($raw['status'],PDB_B02_Relations::STATUS,true)||!PDB_B02_Relations::matches(array_merge($raw,['plant_id'=>(int)$raw['plant_id']]),$req['filters']))throw new RuntimeException('evidence_changed');
            $scope=$req['text_scope']==='target'?'plant_id':$req['text_scope'];
            if((int)$raw[$scope]!==$w['matched']&&$req['query']!=='')throw new RuntimeException('evidence_scope_changed');
            $record=['status'=>$raw['status'],'locator'=>PDB_B02_Search::clean($raw['source_locator']??''),'links'=>[]];
            foreach(PDB_B02_Relations::FIELDS as $key=>$type){
                if($raw[$key]===null&&in_array($key,['quote_id','term_id'],true))continue;
                $p=self::public_post((int)$raw[$key],$type);if(!$p)throw new RuntimeException('endpoint_changed');
                if($key==='plant_id')continue;
                $url=self::local_url(get_permalink($p),home_url('/'));if($url===null)throw new RuntimeException('endpoint_url');
                $record['links'][]=['type'=>$type,'title'=>PDB_B02_Search::clean($p->post_title),'path'=>$url];
            }
            $out[$w['plant']][]=$record;
        }
        if($rows!==PDB_B02_WordPress_Provider::read($db,$sql,$ids))throw new RuntimeException('evidence_changed');
        return $out;
    }
}
