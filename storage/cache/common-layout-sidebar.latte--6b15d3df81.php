<?php

use Latte\Runtime as LR;

/** source: common/layout/sidebar.latte */
final class Template_6b15d3df81 extends Latte\Runtime\Template
{
	public const Source = 'common/layout/sidebar.latte';

	public const Blocks = [
		['sidebar' => 'blockSidebar'],
	];


	public function main(array $ʟ_args): void
	{
		extract($ʟ_args);
		unset($ʟ_args);

		$this->renderBlock('sidebar', get_defined_vars()) /* line 1 */;
	}


	/** {block sidebar} on line 1 */
	public function blockSidebar(array $ʟ_args): void
	{
		extract($this->params);
		extract($ʟ_args);
		unset($ʟ_args);

		echo '<div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
    <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="sidebarMenuLabel">Company name</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2 ';
		echo LR\Filters::escapeHtmlAttr($section == 'Dashboard' ? 'active' : '') /* line 11 */;
		echo '" aria-current="page" href="dashboard">
                        <svg class="bi"><use xlink:href="#house-fill"></use></svg>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2 ';
		echo LR\Filters::escapeHtmlAttr($section == 'Historic' ? 'active' : '') /* line 17 */;
		echo '" href="historic">
                        <svg class="bi"><use xlink:href="#file-earmark"></use></svg>
                        Historic
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2 ';
		echo LR\Filters::escapeHtmlAttr($section == 'Report' ? 'active' : '') /* line 23 */;
		echo '" href="report">
                        <svg class="bi"><use xlink:href="#cart"></use></svg>
                        Report
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2 ';
		echo LR\Filters::escapeHtmlAttr($section == 'Configurations' ? 'active' : '') /* line 29 */;
		echo '" href="configurations">
                        <svg class="bi"><use xlink:href="#people"></use></svg>
                        Configurations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2 ';
		echo LR\Filters::escapeHtmlAttr($section == 'System Status' ? 'active' : '') /* line 35 */;
		echo '" href="system_status">
                        <svg class="bi"><use xlink:href="#graph-up"></use></svg>
                        System Status
                    </a>
                </li>
            </ul>


            <hr class="my-3">

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a class="nav-link nav-link-href d-flex align-items-center gap-2" href="logout">
                        <svg class="bi"><use xlink:href="#door-closed"></use></svg>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
';
	}
}
