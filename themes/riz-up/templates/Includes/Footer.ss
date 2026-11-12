<section class="bg-primary">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav class="footerNav">
					<ul class="nav justify-content-center animated">
						<% loop getMyClass.filter("ShowInFooter", "1") %>
							<li class="nav-item $LinkingMode">
								<a href="$Link" class="nav-link text-white fw-normal">$MenuTitle.XML</a>
							</li>
						<% end_loop %>
						<li class="nav-item link d-none">
							<a href="<% if ClassName!='HomePage' %>{$Link}<% end_if %>#NewsletterFormHolder" class="nav-link text-white fw-normal newsletterFormLink">Newsletter</a>
						</li>
					</ul>
				</nav>
			</div>
		</div>
	</div>
</section>
<footer >
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 col-md-12 text-center d-lg-none  py-3">
				<div class="fs-4 fw-bold">Folgen Sie uns</div>
				<a href="https://www.facebook.com/rizupNiederoesterreich" target="_blank" rel="noopener"><i class="fab fa-facebook-square fa-2x text-primary px-1"></i><span class="visually-hidden">Facebook</span></a>
				<a href="https://www.linkedin.com/company/riz-up/?originalSubdomain=at" target="_blank" rel="noopener"><i class="fab fa-linkedin fa-2x text-primary px-1"></i><span class="visually-hidden">LinkedIN</span></a>
				<a href="https://www.youtube.com/@rizpw" target="_blank" rel="noopener"><i class="fab fa-youtube fa-2x text-primary px-1"></i><span class="visually-hidden">YoutTube</span></a>
			</div>
			<div class="col-12 col-md-6 text-center">
				$SiteConfig.FooterText
			</div>
		</div>
	</div>
</footer>