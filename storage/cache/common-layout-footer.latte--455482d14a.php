<?php

use Latte\Runtime as LR;

/** source: common/layout/footer.latte */
final class Template_455482d14a extends Latte\Runtime\Template
{
	public const Source = 'common/layout/footer.latte';

	public const Blocks = [
		['footer' => 'blockFooter'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('footer', get_defined_vars()) /* line 1 */;
	}


	/** {block footer} on line 1 */
	public function blockFooter(array $ʟ_args): void
	{
		echo '
</html>

';
	}
}
