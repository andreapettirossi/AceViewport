<?php
use xPDO\Transport\xPDOTransport as Transport;
use MODX\Revolution\modSystemSetting;

if (!isset($options[Transport::PACKAGE_ACTION])) return false;
if ($options[Transport::PACKAGE_ACTION] === Transport::ACTION_UNINSTALL) return true;
// Fresh installs create these groups directly. Only move existing beta settings.
foreach ([
    'aceviewport_general'=>['enabled','word_wrap'],
    'aceviewport_editors'=>['tv_enabled','template_enabled','chunk_enabled','snippet_enabled','plugin_enabled'],
    'aceviewport_viewport'=>['tv_offset','element_offset']
] as $group=>$keys) {
    foreach ($keys as $suffix) {
        $row = $object->xpdo->getObject(modSystemSetting::class,'aceviewport.'.$suffix);
        if (!$row || $row->get('namespace') !== 'aceviewport' || $row->get('area') === $group) continue;
        $row->set('area',$group);
        if (!$row->save()) return false;
    }
}
return true;
