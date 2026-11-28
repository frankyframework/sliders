<?php
include 'util.php';
__bindtextdomain("sliders",'sliders');


if (function_exists('bind_textdomain_codeset'))
{
    bind_textdomain_codeset("sliders", 'UTF-8');
}
$MyMetatag->setCss("/static/".getCoreConfig('base/debug/cacheversion')."/sliders/web/css/sliders.css");
?>