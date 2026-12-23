<?php
defined('AUTOMAD') or die;
require_once dirname(__DIR__) . '/Plandalf.php';
echo \Plandalf\Plandalf::block($Automad, 'checkout');
