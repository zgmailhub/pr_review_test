<?php

use Latte\Runtime as LR;

/** source: configurations/index.latte */
final class Template_4d519deb7a extends Latte\Runtime\Template
{
	public const Source = 'configurations/index.latte';

	public const Blocks = [
		['content' => 'blockContent'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		echo "\n";
		$this->renderBlock('content', get_defined_vars()) /* line 3 */;
	}


	public function prepare(): array
	{
		extract($this->params);

		$this->parentName = '../common/layout/layout.latte';
		return get_defined_vars();
	}


	/** {block content} on line 3 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '      <div class="row g-5">
        <div class="col-md-12 col-lg-12">

          <!-- PODIO_CONFIGURATIONS -->
          <div class="title_message_error_update_configurations"><h4 class="mb-3">Podio</h4><div class="error_message_update_configurations ';
		echo LR\Filters::escapeHtmlAttr(isset($update_message) && $update_message == 'Update configurations with Success!!' ? 'success_update_configurations' : 'error_update_configurations') /* line 8 */;
		echo '">';
		echo LR\Filters::escapeHtmlText(isset($update_message) ? $update_message : '') /* line 8 */;
		echo '</div></div>
          <form class="needs-validation" method="POST" action="/configurations" novalidate>
            <div class="col-12">
              <label for="podio_client_id" class="form-label">Client Id</label>
              <input type="text" class="form-control" id="podio_client_id" name="podio_client_id" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($podio_client_id) ? $podio_client_id : 'missing') /* line 12 */;
		echo '" required>
              <div class="invalid-feedback">
                Podio Client Id is required.
              </div>

              <div class="col-12">
                <label for="podio_client_secret" class="form-label">Client Secret</label>
                <input type="text" class="form-control" id="podio_client_secret" name="podio_client_secret" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($podio_client_secret) ? $podio_client_secret : 'missing') /* line 19 */;
		echo '" required>
                <div class="invalid-feedback">
                  Podio Client Secret is required.
                </div>
              </div>

              <div class="col-12">
                <label for="podio_app_id" class="form-label">App Id</label>
                <input type="text" class="form-control" id="podio_app_id" name="podio_app_id" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($podio_app_id) ? $podio_app_id : 'missing') /* line 27 */;
		echo '" required>
                <div class="invalid-feedback">
                  Podio App Id is required.
                </div>
              </div>

              <div class="col-12">
                <label for="podio_app_token" class="form-label">Port</label>
                <input type="text" class="form-control" id="podio_app_token" name="podio_app_token" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($podio_app_token) ? $podio_app_token : 'missing') /* line 35 */;
		echo '" required>
                <div class="invalid-feedback">
                  Podio App Token is required.
                </div>
              </div>
              <!-- /PODIO_CONFIGURATIONS -->

              <hr class="my-4">

          <!-- DATABASE_CONFIGURATIONS -->
          <h4 class="mb-3">Database</h4>
              <div class="col-12">
                <label for="database_host" class="form-label">Host</label>
                <input type="text" class="form-control" id="database_host" name="database_host" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_host) ? $database_host : 'missing') /* line 48 */;
		echo '" required>
                <div class="invalid-feedback">
                  Database Host is required.
                </div>

              <div class="col-12">
                <label for="database_user" class="form-label">User</label>
                <input type="text" class="form-control" id="database_user" name="database_user" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_user) ? $database_user : 'missing') /* line 55 */;
		echo '" required>
                <div class="invalid-feedback">
                  Database User is required.
                </div>
              </div>

              <div class="col-12">
                <label for="database_password" class="form-label">Password</label>
                <input type="text" class="form-control" id="database_password" name="database_password" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_password) ? $database_password : 'missing') /* line 63 */;
		echo '" required>
                <div class="invalid-feedback">
                  Database Password is required.
                </div>
              </div>

              <div class="col-12">
                <label for="database_port" class="form-label">Port</label>
                <input type="text" class="form-control" id="database_port" name="database_port" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_port) ? $database_port : 'missing') /* line 71 */;
		echo '" required>
                <div class="invalid-feedback">
                  Database Port is required.
                </div>
              </div>

                <div class="col-12">
                  <label for="database_name_vigie" class="form-label">Name Vigie</label>
                  <input type="text" class="form-control" id="database_name_vigie" name="database_name_vigie" placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_name_vigie) ? $database_name_vigie : 'missing') /* line 79 */;
		echo '" required>
                  <div class="invalid-feedback">
                    Database Name Vigie is required.
                  </div>
                </div>

                <div class="col-12">
                  <label for="database_name_podio" class="form-label">Name Podio</label>
                  <input type="text" class="form-control" id="database_name_podio" name="database_name_podio"  placeholder="" value="';
		echo LR\Filters::escapeHtmlAttr(isset($database_name_podio) ? $database_name_podio : 'missing') /* line 87 */;
		echo '" required>
                  <div class="invalid-feedback">
                    Database Name Podio is required.
                  </div>
                </div>
                <!-- /DATABASE_CONFIGURATIONS -->

            <hr class="my-4">
              <button class="w-100 btn btn-primary btn-lg  button_layout" id="save_configurations" type="submit">Save</button>
            <hr class="my-4">
          </form>
        </div>
      </div>
';
	}
}
