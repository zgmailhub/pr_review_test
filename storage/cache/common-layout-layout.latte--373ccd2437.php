<?php

use Latte\Runtime as LR;

/** source: common/layout/layout.latte */
final class Template_373ccd2437 extends Latte\Runtime\Template
{
	public const Source = 'common/layout/layout.latte';

	public const Blocks = [
		['content' => 'blockContent'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		echo '<!doctype html>
<html lang="en" data-bs-theme="auto">
';
		$this->createTemplate('head.latte', $this->params, "include")->renderToContentType('html', 'head') /* line 3 */;
		echo '    <body>
';
		$this->createTemplate('header.latte', $this->params, "include")->renderToContentType('html', 'header') /* line 5 */;
		echo '        <div class="container-fluid">
            <div class="row">
';
		$this->createTemplate('sidebar.latte', $this->params, "include")->renderToContentType('html', 'sidebar') /* line 8 */;
		echo '
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">';
		echo LR\Filters::escapeHtmlText($section) /* line 12 */;
		echo '</h1>
                    </div>

';
		$this->renderBlock('content', get_defined_vars()) /* line 15 */;
		echo '                </main>
            </div>
        </div>
    </body>

    <!-- JS LOCAL -->
    <!-- /JS LOCAL -->


';
		$this->createTemplate('js.latte', $this->params, "include")->renderToContentType('html', 'js') /* line 25 */;
		echo '</html>
';
	}


	/** {block content} on line 15 */
	public function blockContent(array $ʟ_args): void
	{
	}
}
