<main>
	<div class="container py-3 py-lg-5">
		<div class="row">
			<% if $Content %>
				<div class="col-12 py-3">
					<article>
						<div class="content">$Content</div>
					</article>
				</div>
			<% end_if %>
			<% loop PartnerCategory %>
				<div class="col-12 py-3 py-lg-5">
					<div class="bg-warning headerTopLine"></div>
					<h2>$Title</h2>
					<div class="row align-items-center-  border border-primary-light g-0 animated">
						<% loop Partner %>
							<div class="col-6 col-md-4 col-lg-3 col-xl-2- py-3- text-center  border- border-primary-light-" data-aos="fade-in">
								<div class="sponsorBox h-100 <% if Logo %><% else %>bg-primary bg-opacity-75<% end_if %>">
									<% if WebLink %>
										<a href="$WebLink" class="holder h-100" target="_blank">
									<% else %>
										<span class="holder">
									<% end_if %>
										<% if Logo %>
											$Logo.Pad(250,180)
										<% else %>
											<img src="$themedResourceURL('/images/blank_250x180.png')" width="250" height="180">
										<% end_if %>
										<span class="fw-normal <% if Logo %><% else %>opacity-100<% end_if %>">$Title</span>
									<% if WebLink %>
										</a>
									<% else %>
										</span>
									<% end_if %>
								</div>
							</div>
						<% end_loop %>
					</div>
				</div>
			<% end_loop %>
		</div>
	</div>
</main>

		