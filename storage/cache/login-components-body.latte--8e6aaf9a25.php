<?php

use Latte\Runtime as LR;

/** source: login/components/body.latte */
final class Template_8e6aaf9a25 extends Latte\Runtime\Template
{
	public const Source = 'login/components/body.latte';

	public const Blocks = [
		['body' => 'blockBody'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('body', get_defined_vars()) /* line 1 */;
	}


	/** {block body} on line 1 */
	public function blockBody(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '<body class="d-flex align-items-center py-4 bg-body-tertiary">

  <!-- MAIN -->
  <main class="form-signin w-100 m-auto">

    <!-- FORM -->
    <form>
      <h1 class="h3 mb-3 fw-normal center_text">Podio Sync Updater</h1>

      <div class="form-floating">
        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
        <label for="floatingInput">Email address</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
        <label for="floatingPassword">Password</label>
      </div>

      <button id="login_psu" class="btn btn-primary w-100 py-2 button_login" type="submit">Login</button>

    </form>
    <!-- /FORM -->
  </main>
  <!-- /MAIN -->

  <!-- JS -->
  <script src="';
		echo LR\Filters::escapeHtmlAttr(LR\Filters::safeUrl(($this->global->fn->asset)($this, '/assets/bootstrap/js/bootstrap.bundle.min.css'))) /* line 28 */;
		echo '"></script>
  <!-- /JS -->

</body>
';
	}
}
