<?php

function currentPage($url, $check){
    return $check == $url;
}

function convertAttrToId($attr){
    $id = str_replace('][', '_', $attr);
    $id = str_replace('[', '_', $id);
    $id = str_replace(']', '', $id);
    return $id;
}

function thHeader($model, $column){
    if(is_array($column) && isset($column['header'])){
        return $column['header'];
    }
    if(is_array($column) && !isset($column['header'])){
        return $model->label($column['attr']);
    }
    return $model->label($column);
}

function like_match($pattern, $subject)
{
    $pattern = str_replace('%', '.*', preg_quote($pattern, '/'));
    return (bool) preg_match("/^{$pattern}$/i", $subject);
}