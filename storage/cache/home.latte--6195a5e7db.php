<?php

use Latte\Runtime as LR;

/** source: home.latte */
final class Template_6195a5e7db extends Latte\Runtime\Template
{
	public const Source = 'home.latte';


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		echo '<!DOCTYPE html>
<html>
<head>
    <title>';
		echo LR\Filters::escapeHtmlText($title) /* line 4 */;
		echo '</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h1>';
		echo LR\Filters::escapeHtmlText($title) /* line 13 */;
		echo '</h1>
                <p>';
		echo LR\Filters::escapeHtmlText($content) /* line 14 */;
		echo '</p>
                <a href="/login" class="btn btn-primary">Ir para Login</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
	}
}
