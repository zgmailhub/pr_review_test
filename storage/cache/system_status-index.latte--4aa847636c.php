<?php

use Latte\Runtime as LR;

/** source: system_status/index.latte */
final class Template_4aa847636c extends Latte\Runtime\Template
{
	public const Source = 'system_status/index.latte';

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
		echo '      <style>
      .status-header {
      background-color: #4CAF50;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 18px;
      margin-bottom: 20px;
      }
      .system-group {
      background-color: white;
      border: 1px solid #ddd;
      margin-bottom: 15px;
      padding: 15px;
      }
      .system-group h2 {
      margin-top: 0;
      margin-bottom: 10px;
      }
      .service-status {
      display: flex;
      justify-content: space-between;
      }
      .service {
      display: flex;
      align-items: center;
      }
      .service-dot {
      height: 10px;
      width: 10px;
      border-radius: 50%;
      margin-right: 10px;
      }
      .service-dot.green {
      background-color: #4CAF50;
      }
      .service-dot.red {
      background-color: #F44336;
      }
      .status-legend {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      font-size: 14px;
      }
      .status-legend div {
      margin: 0 10px;
      display: flex;
      align-items: center;
      }
      </style>

      <div class="status-header">
        All systems are operational
      </div>

      <div class="system-group">
        <h2>SomeGroup</h2>
        <div class="service-status">
          <div class="service">
            <div class="service-dot green"></div>
            HTTP/HTTPS
          </div>
          <div class="service">
            <div class="service-dot green"></div>
            DNS
          </div>
          <div class="service">
            <div class="service-dot green"></div>
            SMTP/IMAP
          </div>
        </div>
      </div>

      <div class="system-group">
        <h2>Group #2</h2>
        <div class="service-status">
          <div class="service">
            <div class="service-dot green"></div>
            HTTP/HTTPS
          </div>
          <div class="service">
            <div class="service-dot green"></div>
            Internal DNS
          </div>
        </div>
      </div>

      <div class="status-legend">
        <div>
          <div class="service-dot green"></div>
          Up
        </div>
        <div>
          <div class="service-dot red"></div>
          Down
        </div>
      </div>

      <footer style="text-align: center; margin-top: 20px; color: #888;">
        Current server time: ';
		echo LR\Filters::escapeHtmlText(date('Y-m-d H:i:s')) /* line 107 */;
		echo '
      </footer>



    ';
	}
}
