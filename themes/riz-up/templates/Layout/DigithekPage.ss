<% include PageMainPart %>

<section>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-8">
				<div>
					<div class="accordion " id="digithekAccordion">
						<% cached 'DigithekCategory', $ID, $DigithekCategory.max('LastEdited'), $DigithekCategory.count(), $LastEdited %>
							<% loop DigithekCategory %>
								<div class="accordion-item">
									<button class="accordion-button <% if not First %>collapsed<% end_if %> h2 mb-0 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-digithekAccordion-{$ID}" aria-expanded="<% if not First %>false<% else %>true<% end_if %>" aria-controls="collapsedigithekAccordion{$ID}">
										$Title
									</button>
									<div id="collapse-digithekAccordion-{$ID}" class="accordion-collapse collapse <% if First %>show<% end_if %>" aria-labelledby="digithekAccordion-{$Pos}" data-bs-parent="#digithekAccordion">
										<div class="accordion-body">
											<% loop Digithek %>
												<a href="$Link" target="_blank" rel="noopener">
													{$PrefixTitle}<strong class="text-body">$Title</strong>{$PostTitle}
												</a>
												<br />
											<% end_loop %>
										</div>
									</div>
								</div>
							<% end_loop %>
						<% end_cached %>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>