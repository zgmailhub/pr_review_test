<?php

use Latte\Runtime as LR;

/** source: login/components/head.latte */
final class Template_704dc9a779 extends Latte\Runtime\Template
{
	public const Source = 'login/components/head.latte';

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

		echo '<head>

    <!-- META DATA -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Podio Sync Updater Vigie">

    <!-- TITLE -->
    <title>';
		echo LR\Filters::escapeHtmlText($title) /* line 10 */;
		echo '</title>
    <!-- /TITLE -->

    <!-- CSS -->
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/bootstrap/css/bootstrap.min.css'))) /* line 14 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/login/css/login.css'))) /* line 15 */;
		echo '" rel="stylesheet">
    <!-- /CSS -->

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, 'assets/modules/login/images/favicon.ico'))) /* line 19 */;
		echo '">
    <!-- /FAVICON -->

</head>
';
	}
}
