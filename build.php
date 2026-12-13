<?php
use MODX\Revolution\{modX,modPlugin,modPluginEvent,modSystemSetting};
use MODX\Revolution\Transport\modPackageBuilder;
use xPDO\Transport\xPDOTransport as T;

if (PHP_SAPI !== 'cli') exit;
if (!isset($modx)) {
    if (empty($argv[1])) exit("Usage: php build.php /path/to/modx\n");
    require rtrim($argv[1],'/').'/config.core.php';
    require MODX_CORE_PATH.'vendor/autoload.php';
    $modx = new modX();
    $modx->initialize('mgr');
}
$builder = new modPackageBuilder($modx);
$builder->createPackage('aceviewport','1.0.0','rc1');
$builder->registerNamespace('aceviewport',false,true,'{core_path}components/aceviewport/');
$code = str_replace('/* JAVASCRIPT */',file_get_contents(__DIR__.'/fit.js'),file_get_contents(__DIR__.'/plugin.php'));
$code = trim(substr($code,5));
$plugin = $modx->newObject(modPlugin::class);
$plugin->fromArray(['name'=>'AceViewport','description'=>'Fit Ace to the Manager viewport while keeping the tree accessible.','plugincode'=>$code,'disabled'=>0]);
preg_match_all("/'(On\\w+FormPrerender)' =>/",$code,$matches);
if(count($matches[1])!==5) throw new Exception('Missing events');
$events=[];
foreach ($matches[1] as $name) {
    $event=$modx->newObject(modPluginEvent::class);
    $event->fromArray(['event'=>$name,'priority'=>10,'propertyset'=>0],'',true,true);
    $events[]=$event;
}
$plugin->addMany($events,'PluginEvents');
$attrs=[T::UNIQUE_KEY=>'name',T::PRESERVE_KEYS=>false,T::UPDATE_OBJECT=>true,
    T::RELATED_OBJECTS=>true,T::RELATED_OBJECT_ATTRIBUTES=>[
        'PluginEvents'=>[T::UNIQUE_KEY=>['pluginid','event'],T::PRESERVE_KEYS=>true,T::UPDATE_OBJECT=>true]
    ]];
$vehicle=$builder->createVehicle($plugin,$attrs);
$vehicle->resolve('file',['source'=>__DIR__.'/aceviewport','target'=>"return MODX_CORE_PATH . 'components/';"]);
$vehicle->resolve('php',['source'=>__DIR__.'/migrate.php']);
$builder->putVehicle($vehicle);
foreach (['enabled'=>1,'word_wrap'=>1,'tv_enabled'=>1,'template_enabled'=>1,'chunk_enabled'=>1,'snippet_enabled'=>1,'plugin_enabled'=>1,'tv_offset'=>180,'element_offset'=>100] as $key=>$value) {
    $setting=$modx->newObject(modSystemSetting::class);
    $setting->fromArray(['key'=>'aceviewport.'.$key,'namespace'=>'aceviewport','area'=>in_array($key,['enabled','word_wrap'],true)
        ? 'aceviewport_general' : ($value===1 ? 'aceviewport_editors' : 'aceviewport_viewport'),
        'value'=>(string)$value,'xtype'=>$value===1?'combo-boolean':'numberfield'],'',true,true);
    $builder->putVehicle($builder->createVehicle($setting,[T::UNIQUE_KEY=>'key',T::PRESERVE_KEYS=>true,T::UPDATE_OBJECT=>false]));
}
$builder->setPackageAttributes([
    'readme'=>file_get_contents(__DIR__.'/INSTALL.txt'),
    'license'=>file_get_contents(__DIR__.'/LICENSE'),
    'changelog'=>file_get_contents(__DIR__.'/CHANGELOG.txt'),
    'author'=>'Andrea Pettirossi',
    'website'=>'https://metododisegno.com',
]);
if (!$builder->pack()) throw new Exception('Build failed');
echo $builder->getSignature().".transport.zip\n";
