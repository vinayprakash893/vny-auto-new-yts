<?php

namespace Composer;

use Composer\Semver\VersionParser;






class InstalledVersions
{
private static $installed = array (
  'root' => 
  array (
    'pretty_version' => 'dev-master',
    'version' => 'dev-master',
    'aliases' => 
    array (
      0 => '9999999-dev',
    ),
    'reference' => 'f65537cdc6f11e135fdc0fbfcaf05524f63ec667',
    'name' => 'seblucas/cops',
  ),
  'versions' => 
  array (
    'bower-asset/dot' => 
    array (
      'pretty_version' => '1.0.3',
      'version' => '1.0.3.0',
      'aliases' => 
      array (
      ),
      'reference' => '195025f06055761f6da3a900251382e788c42d0e',
    ),
    'bower-asset/jquery' => 
    array (
      'pretty_version' => '1.12.4',
      'version' => '1.12.4.0',
      'aliases' => 
      array (
      ),
      'reference' => '5e89585e0121e72ff47de177c5ef604f3089a53d',
    ),
    'bower-asset/jquery-cookie' => 
    array (
      'pretty_version' => 'v1.4.1',
      'version' => '1.4.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '7f88a4e631aba8a8c688fd8999ce6b9bcfd50718',
    ),
    'bower-asset/normalize.css' => 
    array (
      'pretty_version' => '7.0.0',
      'version' => '7.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '73b6b0c7e8690ab5005bca9d7e13d3fb319c98ac',
    ),
    'dimsemenov/magnific-popup' => 
    array (
      'pretty_version' => '1.1.0',
      'version' => '1.1.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '6b7a8088783cbce01034414c1fd2d8e1889093ae',
    ),
    'phpmailer/phpmailer' => 
    array (
      'pretty_version' => 'v5.2.27',
      'version' => '5.2.27.0',
      'aliases' => 
      array (
      ),
      'reference' => 'dde1db116511aa4956389d75546c5be4c2beb2a6',
    ),
    'rsms/js-lru' => 
    array (
      'pretty_version' => 'dev-v2',
      'version' => 'dev-v2',
      'aliases' => 
      array (
      ),
      'reference' => 'v2',
    ),
    'seblucas/cops' => 
    array (
      'pretty_version' => 'dev-master',
      'version' => 'dev-master',
      'aliases' => 
      array (
        0 => '9999999-dev',
      ),
      'reference' => 'f65537cdc6f11e135fdc0fbfcaf05524f63ec667',
    ),
    'seblucas/dot-php' => 
    array (
      'pretty_version' => '1.1.0',
      'version' => '1.1.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'd3cd90c7448b0800b66e5df8613c134c0297b291',
    ),
    'seblucas/php-epub-meta' => 
    array (
      'pretty_version' => '1.0.1',
      'version' => '1.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '6b4f19ebe7d219d970e4c8d92bb93d1b9a16cb66',
    ),
    'seblucas/tbszip' => 
    array (
      'pretty_version' => '2.16.1',
      'version' => '2.16.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '2c50bf309bb4431a24e206f164fdb4a2e6b10b7f',
    ),
    'simonpioli/sortelements' => 
    array (
      'pretty_version' => 'dev-master',
      'version' => 'dev-master',
      'aliases' => 
      array (
        0 => '9999999-dev',
      ),
      'reference' => 'master',
    ),
    'twbs/bootstrap' => 
    array (
      'pretty_version' => 'v3.4.1',
      'version' => '3.4.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '68b0d231a13201eb14acd3dc84e51543d16e5f7e',
    ),
    'twitter/bootstrap' => 
    array (
      'replaced' => 
      array (
        0 => 'v3.4.1',
      ),
    ),
    'twitter/typeahead.js' => 
    array (
      'pretty_version' => 'v0.10.5',
      'version' => '0.10.5.0',
      'aliases' => 
      array (
      ),
      'reference' => '5f198b87d1af845da502ea9df93a5e84801ce742',
    ),
  ),
);







public static function getInstalledPackages()
{
return array_keys(self::$installed['versions']);
}









public static function isInstalled($packageName)
{
return isset(self::$installed['versions'][$packageName]);
}














public static function satisfies(VersionParser $parser, $packageName, $constraint)
{
$constraint = $parser->parseConstraints($constraint);
$provided = $parser->parseConstraints(self::getVersionRanges($packageName));

return $provided->matches($constraint);
}










public static function getVersionRanges($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

$ranges = array();
if (isset(self::$installed['versions'][$packageName]['pretty_version'])) {
$ranges[] = self::$installed['versions'][$packageName]['pretty_version'];
}
if (array_key_exists('aliases', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['aliases']);
}
if (array_key_exists('replaced', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['replaced']);
}
if (array_key_exists('provided', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['provided']);
}

return implode(' || ', $ranges);
}





public static function getVersion($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['version'])) {
return null;
}

return self::$installed['versions'][$packageName]['version'];
}





public static function getPrettyVersion($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['pretty_version'])) {
return null;
}

return self::$installed['versions'][$packageName]['pretty_version'];
}





public static function getReference($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['reference'])) {
return null;
}

return self::$installed['versions'][$packageName]['reference'];
}





public static function getRootPackage()
{
return self::$installed['root'];
}







public static function getRawData()
{
return self::$installed;
}



















public static function reload($data)
{
self::$installed = $data;
}
}
