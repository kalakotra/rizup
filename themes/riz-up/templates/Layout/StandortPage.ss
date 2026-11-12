<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12 py-3">
				<div id="standortCarousel" class="carousel slide d-none d-md-block"  data-bs-ride="carousel" data-bs-interval="0">
					<div class="row g-0">
						<div class="col-1 d-none d-md-block align-self-center">
							<button class="carousel-control-prev w-100 position-relative" type="button" data-bs-target="#standortCarousel" data-bs-slide="prev">
					            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
					            <span class="visually-hidden">Previous</span>
					        </button>
						</div>
						<div class="col-12 col-md-10">
						    <div class="carousel-inner">
						    	<div class="carousel-item active">
						    		<div class="row justify-content-evenly">
								        <% loop getMyClass("LocationOffice").sort("FreeFrom ASC").exclude("Invisible", "1").exclude("LocationID", "0") %>
								            <div class="col-12 col-md-6 col-xxl-3">
								                <div class="SideLocationOffice position-relative mb-3 bg-primary bg-opacity-10" style="background-image: url($Image.URL);">
													<div class="row align-items-end h-100">
														<div class="col-12">
															<div class="p-2 bg-primary text-white fw-normal text-center lh-sm">
																<a href="$LinkURL" class="text-white stretched-link">
																	<div class="fs-xxs">{$SqM}, ab $FreeFrom.format("dd.MM.y")</div>
																	$Title
																</a>
															</div>
														</div>
													</div>
												</div>
								            </div>
								            <% if not Last %>
								            	<% if $MultipleOf(4) %>
								            		</div></div><div class="carousel-item"><div class="row justify-content-center">
								            	<% end_if %>
								            <% end_if %>
								        <% end_loop %>
							        </div>
							    </div>
						    </div>
						</div>
						<div class="col-1 d-none d-md-block align-self-center">
							<button class="carousel-control-next w-100 position-relative" type="button" data-bs-target="#standortCarousel" data-bs-slide="next">
					            <span class="carousel-control-next-icon" aria-hidden="true"></span>
					            <span class="visually-hidden">Next</span>
					        </button>
						</div>
					</div>
				</div>


				<div id="standortCarouselMoblie" class="carousel- slide- d-md-none"  data-bs-ride-="carousel" data-bs-interval-="0">
					<div class="row g-0">
						<div class="col-12">
						    <div class="carousel-inner-">
						    	<% loop Children %>
								<% loop Location %>
								<% loop LocationOffice %>
							    	<div class="carousel-item- <% if isFirst %>active<% end_if %>">
							    		<div class="SideLocationOffice position-relative mb-3 bg-primary bg-opacity-10" style="background-image: url($Image.URL);">
											<div class="row align-items-end h-100">
												<div class="col-12">
													<div class="p-2 bg-primary text-white fw-normal text-center lh-sm">
														<a href="$LinkURL" class="text-white stretched-link">
															<div class="fs-xxs">{$SqM}, ab $FreeFrom.format("dd.MM.y")</div>
															$Title
														</a>
													</div>
												</div>
											</div>
										</div>
								    </div>
							    <% end_loop %>
								<% end_loop %>
								<% end_loop %>
						    </div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 py-3">
				<div class="gMapHolder" id="gMapHolder">
					<% loop Location %>
						<marker data-info="<strong>$Title</strong><br>{$Address}, <br />$City<br/><% if Telephone %><br />$Telephone<% end_if %><% if Email %><br />$Email<% end_if %><% if LocationPage %><br /><br /><a href='$LocationPage.Link'>Details</a><% end_if %>" data-color="$PinColor">{$Address}, $City</marker>
					<% end_loop %>
				</div>
			</div>
			<div class="col-12 <% if SideBoxTitle %>col-lg-8<% end_if %>">
				<div class="row">
					<% loop StandortGroup.exclude("Invisible","1") %>
						<div class="col-12 col-md-6 col-lg-4 py-3">
							<div class="pb-3 text-primary fw-normal">
								<img src="/_resources/themes/riz-up/images/mapicons/{$myColor}.png" class="me-2" alt="map icon" width="21" height="34" /> $Title
							</div>
							<p>$Text</p>
							<div  class="py-3">
								<% loop Standort %>
									<a href="$Link">$Title</a><br/>
								<% end_loop %>
								<% if Last %>
									<br />
									<a href="https://www.coworking-noe.at" target="_blank">Plattform für Büros und Coworking in Niederösterreich</a>
								<% end_if %>
							</div>
						</div>
					<% end_loop %>
				</div>
			</div>
			<% if SideBoxTitle %>
				<div class="col-12 col-lg-3">
					<div class="SideLocationOffice position-relative mb-3 bg-primary bg-opacity-10" style="background-image: url($SideBoxImage.URL);">
						<div class="row align-items-end h-100">
							<div class="col-12">
								<div class="p-2 bg-primary text-white fw-normal text-center lh-sm">
									<a href="$SideBoxLink" class="text-white stretched-link" <% if SideBoxLinkNewWindow %>target="_blank"<% end_if %> >
										$SideBoxTitle
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			<% end_if %>
		</div>
	</div>
</main>