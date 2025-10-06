<?php

use Latte\Runtime as LR;

/** source: common/layout/css.latte */
final class Template_e36db33579 extends Latte\Runtime\Template
{
	public const Source = 'common/layout/css.latte';

	public const Blocks = [
		['css' => 'blockCss'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('css', get_defined_vars()) /* line 1 */;
	}


	/** {block css} on line 1 */
	public function blockCss(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/bootstrap/css/bootstrap.min.css'))) /* line 2 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/common/css/header.css'))) /* line 3 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/common/css/sidebar.css'))) /* line 4 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/common/css/dashboard.css'))) /* line 5 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/common/css/layout.css'))) /* line 6 */;
		echo '" rel="stylesheet">
    <link href="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/modules/configurations/css/configurations.css'))) /* line 7 */;
		echo '" rel="stylesheet">
';
	}
}
