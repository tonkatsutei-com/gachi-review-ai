<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Pro\Scraping\Reddit;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Rate_Limit_Exception as Base_Rate_Limit_Exception;
final class Rate_Limit_Exception extends Base_Rate_Limit_Exception {
}
