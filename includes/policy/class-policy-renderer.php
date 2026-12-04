<?php
declare(strict_types=1);
namespace Tonkatsutei\Gachi_Review_AI\Policy;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
use Tonkatsutei\Gachi_Review_AI\Template\Php_Renderer;
final class Policy_Renderer {
	public function content(): string {
		return ( new Php_Renderer() )->render( 'policy/policy' );
	}
}
