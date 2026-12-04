<?php
if (!defined('ABSPATH')) { exit; }

/** Restricted Atlas records must not expose registered meta in public REST responses.
 * REST edit context remains available only to users with the relevant capability.
 * A valid web password is intentionally not an editorial REST authorization.
 */
function pdba_b06_rest_collection_privacy($args,$request) {
    $hook=current_filter();
    $type=substr($hook,5,-6); // rest_{post_type}_query
    if (!isset(pdba_content_types()[$type])) return $args;
    $object=get_post_type_object($type);
    if ($request['context']==='edit' && $object && current_user_can($object->cap->edit_posts)) return $args;
    unset($args['post_password']);
    $args['post_status']='publish';
    $args['has_password']=false;
    return $args;
}
function pdba_b06_rest_response_privacy($response,$post,$request) {
    if (!($response instanceof WP_REST_Response) || !($post instanceof WP_Post) || !isset(pdba_content_types()[$post->post_type])) return $response;
    if ($post->post_status==='publish' && $post->post_password==='') return $response;
    if ($request['context']==='edit' && current_user_can('edit_post',(int)$post->ID)) return $response;
    $data=$response->get_data();
    $safe=array_intersect_key($data,array('id'=>true,'type'=>true,'status'=>true));
    foreach (array('content','excerpt') as $field) {
        if (array_key_exists($field,$data)) $safe[$field]=array('rendered'=>'','protected'=>true);
    }
    $response->set_data($safe);
    foreach (array_keys($response->get_links()) as $rel) $response->remove_link($rel);
    $response->header('Cache-Control','private, no-store');
    return $response;
}
foreach (array_keys(pdba_content_types()) as $pdba_rest_type) {
    add_filter('rest_'.$pdba_rest_type.'_query','pdba_b06_rest_collection_privacy',PHP_INT_MAX,2);
    add_filter('rest_prepare_'.$pdba_rest_type,'pdba_b06_rest_response_privacy',PHP_INT_MAX,3);
}
unset($pdba_rest_type);
