<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12 <% if $Parent.Children %>col-lg-8<% end_if %>">
				<% if ShowOlderTo %>
					<div class="accordion " id="pressArchivAccordion">
					    <% loop myPressLinkForPressPage_Grouped.GroupedBy(previewDate_Year) %>
					        <div class="accordion-item">
				                <button class="accordion-button <% if not First %>collapsed<% end_if %> h2 mb-0 fw-bold text-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-pressArchivAccordion-{$Pos}" aria-expanded="<% if not First %>false<% else %>true<% end_if %>" aria-controls="collapsepressArchivAccordion{$Pos}">
				                    $previewDate_Year
				                </button>
					            <div id="collapse-pressArchivAccordion-{$Pos}" class="accordion-collapse collapse <% if First %>show<% end_if %>" aria-labelledby="pressArchivAccordion-{$Pos}" data-bs-parent="#pressArchivAccordion">
					                <div class="accordion-body">
					                	<ul class="PagePressLink">
						                    <% loop $Children %>
						                    	<li>
													<div class="row py-3">
														<div class="col-2 text-center">
															<div class="border-end border-2">
																<div class="text-uppercase">$myMonth</div>
																<div class="display-5 text-primary">$Datum.Format("d")</div>
																<div class="text-uppercase">$Datum.Format("Y")</div>
															</div>
														</div>
														<div class="col-10">
															<% if ExternalLink %>
																<a href="$ExternalLink" target="_blank" class="d-block fs-xs mb-3"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Title</span></a>
															<% end_if %>

															<% if PDF %>
																<a href="$PDF.URL" target="_blank" class="d-block fs-xs mb-3"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Title</span></a>
															<% end_if %>

															<% if FotoDownload %>
																<a href="$FotoDownload.URL" target="_blank" class="d-block fs-xs"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$FotosCaption</span></a>
															<% end_if %>
														</div>
													</div>
												</li>
						                    <% end_loop %>
						                </ul>
					                </div>
					            </div>
					        </div>
					    <% end_loop %>
					</div>
						<% loop myPressLinkForPressPage_Grouped %>

						<% end_loop %>
				<% else %>
					<ul class="PagePressLink">
						<% loop myPressLinkForPressPage %>
							<li>
								<div class="row py-3">
									<div class="col-2 text-center">
										<div class="border-end border-2">
											<div class="text-uppercase">$myMonth</div>
											<div class="display-5 text-primary">$Datum.Format("d")</div>
										</div>
									</div>
									<div class="col-10">
										<% if ExternalLink %>
											<a href="$ExternalLink" target="_blank" class="d-block fs-xs mb-3"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Title</span></a>
										<% end_if %>

										<% if PDF %>
											<a href="$PDF.URL" target="_blank" class="d-block fs-xs mb-3"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Title</span></a>
										<% end_if %>

										<% if FotoDownload %>
											<a href="$FotoDownload.URL" target="_blank" class="d-block fs-xs"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$FotosCaption</span></a>
										<% end_if %>
									</div>
								</div>
							</li>
						<% end_loop %>
					</ul>
				<% end_if %>
			</div>
			<div class="col-12 col-lg-3 py-3">
				<% loop $Parent.Children %>
					<div class="pb-3 lh-1">
						<a href="$Link" class="fs-xs <% if $LinkingMode='current' || $LinkingMode='section' %>text-decoration-underline<% end_if %>"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Title</span></a>
					</div>
				<% end_loop %>
			</div>
		</div>
	</div>
</main>