<?php

use Latte\Runtime as LR;

/** source: login/index.latte */
final class Template_143cf726f2 extends Latte\Runtime\Template
{
	public const Source = 'login/index.latte';


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		echo '<!doctype html>
<html lang="en" data-bs-theme="auto">

';
		$this->createTemplate('components/head.latte', $this->params, "include")->renderToContentType('html', 'head') /* line 4 */;
		echo "\n";
		$this->createTemplate('components/body.latte', $this->params, "include")->renderToContentType('html', 'body') /* line 6 */;
		echo '
</html>
';
	}
}
