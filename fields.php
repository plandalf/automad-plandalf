<?php
defined('AUTOMAD') or die;
require_once __DIR__ . '/Plandalf.php';
/*
@{ plandalfHost } @{ plandalfDefaultMode } @{ checkboxPlandalfLoadOnEveryPage }
@{ plandalfCheckoutLink } @{ plandalfTimerSlug } @{ plandalfButtonText }
@{ plandalfOpensAs } @{ plandalfShowsAs } @{ plandalfCheckoutSize }
@{ plandalfAlignment } @{ plandalfCssClass } @{ plandalfMode }
*/
echo \Plandalf\Plandalf::footer($Automad->Shared);
