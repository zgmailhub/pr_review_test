<?php

use Latte\Runtime as LR;

/** source: common/layout/head.latte */
final class Template_14d0c6d263 extends Latte\Runtime\Template
{
	public const Source = 'common/layout/head.latte';

	public const Blocks = [
		['head' => 'blockHead'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('head', get_defined_vars()) /* line 1 */;
	}


	/** {block head} on line 1 */
	public function blockHead(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '
<head>

    <!-- META DATA -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Podio Sync Updater ViGIE">
    <!-- !META DATA -->

    <!-- TITLE -->
    <title>Podio Sync Updater</title>
    <!-- /TITLE -->

    <!-- CSS -->
';
		$this->createTemplate('css.latte', $this->params, "include")->renderToContentType('html', 'css') /* line 16 */;
		echo '    <!-- /CSS -->

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, 'assets/modules/login/images/favicon.ico'))) /* line 20 */;
		echo '">
    <!-- /FAVICON -->

</head>

';
	}
}
