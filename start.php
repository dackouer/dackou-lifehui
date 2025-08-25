#!/usr/bin/env php
<?php
chdir(__DIR__);
require_once __DIR__ . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/dackou-components/dackou-model/vendor/autoload.php';
support\App::run();
