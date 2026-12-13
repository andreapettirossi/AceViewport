<?php
/**
 * AceViewport — More code. Less scrolling.
 * @author Andrea Pettirossi
 * @link https://metododisegno.com
 * @license MIT
 */
$areas = [
    'OnDocFormPrerender' => 'tv',
    'OnTempFormPrerender' => 'template',
    'OnChunkFormPrerender' => 'chunk',
    'OnSnipFormPrerender' => 'snippet',
    'OnPluginFormPrerender' => 'plugin',
];
$area = $areas[$modx->event->name] ?? null;
if (!$area || !$modx->getOption('aceviewport.enabled', null, true)
    || !$modx->getOption("aceviewport.{$area}_enabled", null, true)) return;

$tv = $area === 'tv';
$key = $tv ? 'tv_offset' : 'element_offset';
$default = $tv ? 180 : 100;
$offset = filter_var($modx->getOption('aceviewport.'.$key, null, $default),
    FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>2000,'default'=>$default]]);
$wrap = filter_var($modx->getOption('aceviewport.word_wrap', null, true), FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
$selector = $tv ? '.modx-tv-type-ace .ace_editor' : '.ace_editor';
$modx->regClientStartupHTMLBlock(<<<HTML
<style>
.ace_editor.av-fit:not(.ace_maximized) {
    min-height: max(160px, calc(100vh - {$offset}px)) !important;
}
</style>
<script>
(function (selector, forceWrap) {
/* JAVASCRIPT */
})('{$selector}', {$wrap});
</script>
HTML
);
