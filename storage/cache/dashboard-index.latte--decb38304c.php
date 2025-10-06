<?php

use Latte\Runtime as LR;

/** source: dashboard/index.latte */
final class Template_decb38304c extends Latte\Runtime\Template
{
	public const Source = 'dashboard/index.latte';

	public const Blocks = [
		['page_css' => 'blockPage_css', 'content' => 'blockContent'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		echo "\n";
		$this->renderBlock('page_css', get_defined_vars()) /* line 3 */;
		echo "\n";
		$this->renderBlock('content', get_defined_vars()) /* line 6 */;
	}


	public function prepare(): array
	{
		extract($this->params);

		$this->parentName = '../common/layout/layout.latte';
		return get_defined_vars();
	}


	/** {block page_css} on line 3 */
	public function blockPage_css(array $ʟ_args): void
	{
	}


	/** {block content} on line 6 */
	public function blockContent(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '

    <div class="row mb-2">

      <div class="col-md-6">
        <div class="card flex-md-row mb-4 box-shadow h-md-250">
          <div class="card-body d-flex flex-column align-items-start">

            <h3 class="mb-0">
              <label>Sensors Podio</label>
            </h3>
            <div class="mb-1 text-muted">';
		echo LR\Filters::escapeHtmlText(date('Y-m-d H:i:s')) /* line 18 */;
		echo '</div>
            <p class="card-text mb-auto">Widget with the total number of subscribers accounted for on Podio Cloud ViGIE.</p>

          </div>
          <div style="width: 300px; height: 200px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_podio ?? 'NA') /* line 22 */;
		echo '</label></div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card flex-md-row mb-4 box-shadow h-md-250">
          <div class="card-body d-flex flex-column align-items-start">

            <h3 class="mb-0">
              <label>Sensors Database<label>
            </h3>
            <div class="mb-1 text-muted">';
		echo LR\Filters::escapeHtmlText(date('Y-m-d H:i:s')) /* line 33 */;
		echo '</div>
            <p class="card-text mb-auto">Widget with the total number of subscribers accounted for on Database ViGIE.</p>

          </div>
          <div style="width: 300px; height: 200px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_database ?? 'NA') /* line 37 */;
		echo '</label></div>
        </div>
      </div>
    </div>

    <hr class="my-4">

    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Podio Combo1</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo1_podio ?? 'NA') /* line 54 */;
		echo '</label></div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Database Combo1</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo1_database ?? 'NA') /* line 65 */;
		echo '</label></div>
          </div>
      </div>

    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Podio Combo2</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo2_podio ?? 'NA') /* line 79 */;
		echo '</label></div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Database Combo2</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo2_database ?? 'NA') /* line 90 */;
		echo '</label></div>
          </div>
        </div>
      </div>
    </div>


  <div class="container">
    <div class="row">
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">
              <h5 class="mb-0">
                <label>Sensors Podio Combo3</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo3_podio ?? 'NA') /* line 106 */;
		echo '</label></div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">
              <h5 class="mb-0">
                <label>Sensors Database Combo3</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo3_database ?? 'NA') /* line 116 */;
		echo '</label></div>
          </div>
        </div>
    </div>
  </div>


      <div class="container">
        <div class="row">
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Podio Combo9</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo9_podio ?? 'NA') /* line 133 */;
		echo '</label></div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Database Combo9</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_combo9_database ?? 'NA') /* line 144 */;
		echo '</label></div>
          </div>
        </div>
      </div>
        </div>

    <div class="container">
      <div class="row">
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Podio Archived</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #327fa0; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_archived_podio ?? 'NA') /* line 160 */;
		echo '</label></div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="card flex-md-row mb-4 box-shadow h-md-250">
            <div class="card-body d-flex flex-column align-items-start">

              <h5 class="mb-0">
                <label>Sensors Database Archived</label>
              </h5>
            </div>
            <div style="width: 200px; height: 65px; background-color: #584c4c; border-bottom-right-radius: 5px; border-top-right-radius: 5px; display: flex; justify-content: center; align-items: center;"><label style="font-size: 40px; color:white;">';
		echo LR\Filters::escapeHtmlText($number_sensors_archived_database ?? 'NA') /* line 171 */;
		echo '</label></div>
          </div>
        </div>
      </div>
  </div>

    </div>

  ';
	}
}
