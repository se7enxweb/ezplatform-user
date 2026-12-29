<?php

/**
 * Bootstrap for the unit tests inside a project that has this package installed.
 *
 * @copyright Copyright (C) 7x. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
$loader = require getcwd() . '/vendor/autoload.php';
$loader->addPsr4('EzSystems\\EzPlatformUserBundle\\Tests\\', __DIR__ . '/bundle/');
$loader->addPsr4('EzSystems\\EzPlatformUser\\Tests\\', __DIR__ . '/lib/');
