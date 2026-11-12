<header  data-info="$checkWidgetId.SideBarID -- $SideBarID">
	<div class="container">
		<div class="row justify-content-between">
			<div class="col-6 col-lg-3 ">
				<a href="home/"><img src="$themedResourceURL('/images/riz-up-neu-2026.png')" alt="riz-up logo" class="logo p-3" width="215" height="150" /></a>
			</div>
			<div class="col-6 col-lg-9 d-none d-lg-block">
				<div class="row h-100">
					<div class="col-2 text-end- d-none">
						<img src="$themedResourceURL('/images/noe_logo.jpg')" alt="NOE Logo" class="headerNoe"  />
					</div>
					<div class="col-5 fs-2- fw-bold text-primary py-1">
						$SiteConfig.Tagline
					</div>
					<div class="col-7 text-end">
						<% include MetaNavigation %>
					</div>
					<div class="col-12 align-self-end d-none">
						<% include Navigation %>
					</div>
					<div class="col-12 text-end align-self-end">
						<button class="hamburger hamburger--squeeze" type="button">
							<span class="hamburger-box">
								<span class="hamburger-inner"></span>
								<span class="d-none-special">menu</span>
							</span>
						</button>
					</div>
				</div>
			</div>
			<div class="col-6 d-lg-none align-self-center text-end">
				<button type="button" class="btn btn-link fw-normal" data-bs-toggle="modal" data-bs-target="#searchFormModal">
					<i class="fal fa-search"></i> SUCHE
				</button>
                <button class="hamburger hamburger--squeeze" type="button">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                        <span class="d-none-special">menu</span>
                    </span>
                </button>
            </div>
		</div>
	</div>
</header>
<div class="modal fade" id="searchFormModal" tabindex="-1" aria-labelledby="searchFormModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-fullscreen">
		<div class="modal-content bg-primary bg-opacity-75">
			<div class="modal-body">
				<div class="container h-100">
					<div class="row h-100">
						<div class="col-12 py-3 align-self-start">
							<button type="button" class="btn-close text-white bg-primary" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="col-12 py-3">
							$SearchForm
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="mobileMenu" class="animated shadow d-lg-none-">
	<div class="container">
		<div class="row">
			<div class="col-6 ">
				<a href="home/"><img src="$themedResourceURL('/images/riz-up-neu-2026.png')" alt="riz-up logo" class="logo" width="215" height="150" /></a>
			</div>
			<div class="col-6 text-end">
				<div class="row h-100">
					<div class="col-12 align-self-center">
		                <button class="hamburger hamburger--squeeze" type="button">
		                    <span class="hamburger-box">
		                        <span class="hamburger-inner"></span>
		                        <span class="d-none-special">menu</span>
		                    </span>
		                </button>
					</div>
				</div>
            </div>
			<div class="col-12">
				<% include MobileNavigation %>
			</div>
		</div>
	</div>
</div>