<main class="bg-primary bg-opacity-10">
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12">
				<a href="$Parent.Link" class="fs-xs fw-normal"><i class="fas fa-chevron-right fs-xxs"></i> Zur &Uuml;bersicht</a>
			</div>
			<div class="col-12 col-lg-8 text-center">
				<h1>$LandPlanTitle</h1>
				<div class="fs-5">$LandPlanText</div>
			</div>
		</div>
	</div>
</main>

<section>
	<div class="container py-3 py-lg-5">
		<div class="row ">
			<div class="col-12 text-center h1">
				Bezirk $Title
			</div>
			<div class="col-12 <% if Location %>col-lg-9<% end_if %> py-3">
				<div class="row">
					<% loop AnsprechPartner.sort('SortInRegion') %>
						<div class="col-12 col-md-6 col-lg-6 col-xl-4 py-3">
							<div class="teamMemberBox shadow h-100 py-3 px-5 bg-white">
								<div class="row h-100">
									<div class="col-12 pt-3 text-center">
										$Picture.FocusFill(250,350)
										<div class="h4 pt-3">$fullName</div>
										<div class="fs-xs">
											$Position.Title
										</div>
									</div>
									<div class="col-12 align-self-end py-3 text-center">
										<% if HideContactInfo != 1 %>
											<% if Telephone %><a href="tel://$getTelephoneStriped"><i class="fas fa-phone-square-alt fa-2x"></i></a><% end_if %>
											<a href="mailto:$Email" ><i class="fas fa-envelope-square fa-2x"></i></a>
										<% end_if %>
									</div>
								</div>
							</div>
						</div>
					<% end_loop %>
					<% loop AdditionalAnsprechPartner %>
						<div class="col-12 col-md-6 col-lg-6 col-xl-4 py-3">
							<div class="teamMemberBox shadow h-100 py-3 px-5 bg-white">
								<div class="row h-100">
									<div class="col-12 pt-3 text-center">
										$Picture.FocusFill(250,350)
										<div class="h4 pt-3">$fullName</div>
										<div class="fs-xs">
											$AdditionalPosition.Title
										</div>
									</div>
									<div class="col-12 align-self-end py-3 text-center">
										<% if Telephone %><a href="tel://$getTelephoneStriped"><i class="fas fa-phone-square-alt fa-2x"></i></a><% end_if %>
										<a href="mailto:$Email" ><i class="fas fa-envelope-square fa-2x"></i></a>
									</div>
								</div>
							</div>
						</div>
					<% end_loop %>
				</div>
			</div>
			<% if Location %>
				<div class="col-12 col-lg-3 py-3">
					<% loop Location %>
						<div class="pb-3">
							<div class="bg-warning headerTopLine"></div>
							<div class="h5 fw-bolder text-uppercase">$Title </div>
							<div class="col-12 fw-normal text-primary">
								$Address 
								<br />
								<% if $AdditionalAddress %>
									$AdditionalAddress
									<br />
								<% end_if %>
								$City
								<% if Telephone %> 
									<br />T <a href="tel://$Telephone">$Telephone</a> 
								<% end_if %>
								<% if Fax %> 
									<br />F $Fax
								<% end_if %>
								<% if Mail %> 
									<br />M <a href="mailto://$Mail">$Mail</a> 
								<% end_if %>
							</div>
						</div>
					<% end_loop %>

					<div class="gMapHolder" id="gMapHolder">
						<% loop Location %>
							<marker data-info="<strong>$Title</strong><br />{$Address},<br />$City" data-color="$PinColor">{$Address}, $City</marker>
						<% end_loop %>
					</div>
				</div>
			<% end_if %>
			<div class="col-12 py-3 ">
				<div class="bg-warning headerTopLine"></div>
				<div class="h1">
					$FormularTitle
				</div>
			</div>
			<div class="col-12">
				<div
				data-form-id='43194423-d888-f011-b4cc-000d3a68644d'
				data-form-api-url='https://public-eur.mkt.dynamics.com/api/v1.0/orgs/1a64e947-1137-f011-9a42-000d3a248d49/landingpageforms'
				data-cached-form-url='https://assets1-eur.mkt.dynamics.com/1a64e947-1137-f011-9a42-000d3a248d49/digitalassets/forms/43194423-d888-f011-b4cc-000d3a68644d' ></div>
				<script src = 'https://cxppusa1formui01cdnsa01-endpoint.azureedge.net/eur/FormLoader/FormLoader.bundle.js' ></script>
			</div>
		</div>
	</div>
</section>

