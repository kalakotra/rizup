<main class="bg-secondary">
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12 py-3 py-lg-5">
				<div class="row" data-masonry='{"percentPosition": true }'>
					<% loop getTestimonials %>
						<div class="col-12 col-md-6 col-lg-3 py-3">
							<div class="bg-white rounded-5 p-3 text-center">
								<% if Personbild %>
									<div class="py-3">
										$Personbild.Pad(200,200)
									</div>
								<% end_if %>

								<% if Logo %>
									<div class="py-3">
										$Logo.ScaleMaxWidth(200)
									</div>
								<% end_if %>
								
								<button class="btn btn-link h6 fw-bold m-0 stretched-link" data-bs-toggle="modal" data-bs-target="#pop{$ID}">$Title</button>
							
								<p class="fs-xs mb-0">$Teaser</p>
							</div>
							<div class="modal fade" id="pop{$ID}" tabindex="-1" aria-labelledby="pop{$ID}Label" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<div class="modal-title h6 fw-bold" id="pop{$ID}Label">$Title</div>
											<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body innerkspop">
											<div class="row">
												<% if Personbild %>
													<div class="col-12 <% if Logo %>col-md-6<% end_if %> text-center py-3">$Personbild.ScaleMaxWidth(200)</div>
												<% end_if %>
												<% if Logo %>
													<div class="col-12 <% if Personbild %>col-md-6<% end_if %> text-center py-3">$Logo.ScaleMaxWidth(200)</div>
												<% end_if %>
												<div class="col-12 py-3">
													<p>$Text</p>
													<% if WeiterLink %>
														<a href="$WeiterLink" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i> <span class="fw-normal ps-2">$WeiterLinkCaption</span></a><br>
													<% end_if %>
													<% if Download %>
														<a href="$Download.URL" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i> <span class="fw-normal ps-2">Download</span></a><br>
													<% end_if %>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<% end_loop %>

					<% loop getMyClass("QuoteText").filter("Kundenstimmen", "1") %>
						<div class="col-12 col-md-6 col-lg-3 py-3">
							<div class="bg-white rounded-5 p-3 text-center">
								<% if Picture %>
									<div class="py-3">
										$Picture.Pad(200,200)
									</div>
								<% end_if %>
								
								<button class="btn btn-link h6 fw-bold m-0 stretched-link" data-bs-toggle="modal" data-bs-target="#popQ{$ID}">$Title</button>
							
								<p class="fs-xs mb-0">$Text.limitWordCount(10)</p>
							</div>
							<div class="modal fade" id="popQ{$ID}" tabindex="-1" aria-labelledby="popQ{$ID}Label" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<div class="modal-title h6 fw-bold" id="popQ{$ID}Label">$Title</div>
											<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body innerkspop">
											<div class="row">
												<% if Picture %>
													<div class="col-12 text-center py-3">$Picture.ScaleMaxWidth(200)</div>
												<% end_if %>

												<div class="col-12 py-3">
													<p>$Text</p>
													<% if WeiterLink %>
														<a href="$WeiterLink" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i> <span class="fw-normal ps-2">$WeiterLinkCaption</span></a><br>
													<% end_if %>
													<% if Download %>
														<a href="$Download.URL" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i> <span class="fw-normal ps-2">Download</span></a><br>
													<% end_if %>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<% end_loop %>
					
				</div>
			</div>
		</div>
	</div>
</main>