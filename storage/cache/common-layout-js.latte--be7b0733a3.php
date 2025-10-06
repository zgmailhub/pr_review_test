<?php

use Latte\Runtime as LR;

/** source: common/layout/js.latte */
final class Template_be7b0733a3 extends Latte\Runtime\Template
{
	public const Source = 'common/layout/js.latte';

	public const Blocks = [
		['js' => 'blockJs'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('js', get_defined_vars()) /* line 1 */;
	}


	/** {block js} on line 1 */
	public function blockJs(array $ʟ_args): void
	{
		echo '
    <!-- JS -->
    <!-- /JS -->

';
	}
}
