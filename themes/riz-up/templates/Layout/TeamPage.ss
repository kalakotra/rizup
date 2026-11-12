<% include PageMainPart %>
<% cached 'AnsprechPartner', $ID, $getMyClass("AnsprechPartner").filter('ShowInTeam',1).max('LastEdited'), $getMyClass("AnsprechPartner").filter('ShowInTeam',1).count(), $LastEdited %>
	<section class="bg-primary bg-opacity-10 d-none">
		<div class="container py-3 py-lg-5" id="teamHolder">
			<div class="row">
				<div class="col-12 text-center h1">
					$IndexTitle
				</div>
				<div class="col-12 text-center py-3 fs-3">
					<% loop $getMyGroupedClass("AnsprechPartner", "Surname", "ShowInTeam").GroupedBy(TitleFirstLetter) %>
						<button class="btn btn-link <% if not First %>collapsed<% end_if %> fs-3" type="button" data-bs-toggle="collapse" data-bs-target="#letter-{$TitleFirstLetter}" aria-expanded="<% if First %>true<% else %>false<% end_if %>" aria-controls="#letter-{$TitleFirstLetter}">
							$TitleFirstLetter
						</button>
					<% end_loop %>
				</div>
			</div>
			<% loop $getMyGroupedClass("AnsprechPartner", "Surname", "ShowInTeam").GroupedBy(TitleFirstLetter) %>
				<div class="row accordion-collapse collapse <% if First %>show<% end_if %> " id="letter-{$TitleFirstLetter}" data-bs-parent="#teamHolder">
					<% loop $Children %>
						<div class="col-12 col-md-6 col-lg-4 col-xl-3 py-3">
							<div class="teamMemberBox shadow h-100 py-3 px-5 bg-white">
								<div class="row h-100">
									<div class="col-12 py-3 text-center">
										$Picture.FocusFill(250,350)
										<div class="h2 pt-3">$fullName</div>
										<div class="h5-">
											<% if $SubPosition %>
												$SubPosition
												<br />
											<% end_if %>
											$Position.Title
										</div>
									</div>
									<div class="col-12 align-self-end d-grid py-3">
										<a href="mailto:$Email" class="btn btn-primary">E-Mail schreiben</a>
									</div>
								</div>
								<% if LinkedIn %>
									<a href="$LinkedIn" target="_blank" rel="noopener"><i class="fab fa-linkedin fa-2x "></i></a>
								<% end_if %>
							</div>
						</div>
					<% end_loop %>
				</div>
			<% end_loop %>
		</div>
	</section>
<% end_cached %>

<section class="bg-primary bg-opacity-10">
	<div class="container py-3 py-lg-5">
		<div class="row">
			<div class="col-12 text-center h1">
				$IndexTitle
			</div>
		</div>
		<div class="row py-3">
			<% loop getMyClass("AnsprechPartnerPosition") %>
				<% if $Top.getMyClass("AnsprechPartner").filter("PositionID", $ID).filter("ShowInTeam", "1") %>
					<div class="col-12 py-3 pt-5 h2">$Title</div>
					<% cached 'AnsprechPartner', $ID, $Top.getMyClass("AnsprechPartner").filter("PositionID", $ID).filter("ShowInTeam", "1").max('LastEdited'), $Top.getMyClass("AnsprechPartner").filter("PositionID", $ID).filter("ShowInTeam", "1").count(), $LastEdited %>
						<% loop $Top.getMyClass("AnsprechPartner").filter("PositionID", $ID).filter("ShowInTeam", "1").sort("SortManual") %>
							<div class="col-12 col-md-6 col-xl-4 col-xl-3- py-3">
								<div class="teamMemberBox shadow h-100 py-3 px-5 bg-white">
									<div class="row h-100">
										<div class="col-12 py-3 text-center">
											$Picture.FocusFill(250,350)
											<div class="h2 pt-3">$fullName</div>
											<div class="h5-">
												<% if $SubPosition %>
													$SubPosition
													<br />
												<% end_if %>
												<% if $KontaktPosition %>
													$KontaktPosition
												<% end_if %>
											</div>
										</div>
										<div class="col-12 align-self-end d-grid py-3">
											<a href="mailto:$Email" class="btn btn-primary">E-Mail schreiben</a>
										</div>
									</div>
									<% if LinkedIn %>
										<a href="$LinkedIn" target="_blank" rel="noopener"><i class="fab fa-linkedin fa-2x "></i></a>
									<% end_if %>
								</div>
							</div>
						<% end_loop %>
					<% end_cached %>
				<% end_if %>
			<% end_loop %>
		</div>
	</div>
</section>