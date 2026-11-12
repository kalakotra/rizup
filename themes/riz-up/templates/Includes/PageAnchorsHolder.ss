<% loop PageAnchor %>
	<div id="anchor_$ID" class="py-3 py-lg-5">
		<% if Title %><h2>$Title</h2><% end_if %>
		$Text

		<% if Image %>
			<div id="anchorCarosel_{$ID}" class="carousel slide py-3"  data-bs-ride="carousel" data-bs-interval="0">
				<div class="row g-0">
					<div class="col-1 position-relative">
						<button class="carousel-control-prev w-100" type="button" data-bs-target="#anchorCarosel_{$ID}" data-bs-slide="prev">
				            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
				            <span class="visually-hidden">Previous</span>
				        </button>
					</div>
					<div class="col-10">
						<div class="carousel-inner">
					    	<div class="carousel-item active">
					    		<div class="row">
						        	<% loop Image.sort("SortOrder") %>
						        		<div class="col-6 col-md-4 col-lg-2 imageFillWidth py-3">
							            	<a href="$URL" data-fancybox="gallery{$Up.ClassName}">$FocusFill(150,200)</a>
							            </div>
						            	<% if not Last %>
						            		<% if $MultipleOf(6) %>
						            			</div></div><div class="carousel-item"><div class="row">
						            		<% end_if %>
						            	<% end_if %>
						        	<% end_loop %>
						        </div>
					        </div>
					    </div>
					</div>
					<div class="col-1 position-relative">
						<button class="carousel-control-next w-100" type="button" data-bs-target="#anchorCarosel_{$ID}" data-bs-slide="next">
				            <span class="carousel-control-next-icon" aria-hidden="true"></span>
				            <span class="visually-hidden">Next</span>
				        </button>
					</div>
				</div>
			</div>
		<% end_if %>

		<% if getFilteredSponsor %>
			<div class="row my-3 border border-primary-light g-0 animated">
				<% loop getFilteredSponsor %>
					<div class="col-12 col-md-6 col-lg-4">
						<div class="sponsorBox">
							<% if WebLink %>
								<a href="http://$WebLink" target="_blank" class="holder">
							<% else %>
								<span class="holder">
							<% end_if %>
								$Picture.Pad(250,180)
								<span class="fw-normal">$Title</span>
							<% if WebLink %>
								</a>
							<% else %>
								</span>
							<% end_if %>
						</div>
					</div>
				<% end_loop %>
			</div>
		<% end_if %>

		<% if Mieter %>
			<% loop getSortedMieter %>
				<div class="row py-3 border-bottom border-primary-light  <% if First %>border-top<% end_if %>">
					
					<div class="col-12 col-lg-2 text-center  py-3">
						<% if Picture %>$Picture<% end_if %>
					</div>
					
					<div class="col-12 col-md-6 col-lg-5 py-3 border-start border-primary-light ">
						<div class="fw-bold">$Title</div>
						Branche: 
						<div class="ps-3">
							$Description
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-5 py-3 border-start border-primary-light ">
						<div class="fw-normal">Kontakt:</div>
						<div class="ps-1 pb-1">$Contact</div>
						<% if Telephone %>
						<div class="fw-normal">Telefon:</div>
						<div class="ps-1 pb-1">$Telephone</div>
						<% end_if %>
						<% if WebLink %>
							<div class="fw-normal">Website:</div>
							<div class="ps-1 pb-1"><a href="http://$WebLink" target="_blank">$WebLink</a></div>
						<% end_if %>
						<% if Email %>
							<div class="fw-normal">E-Mail:</div>
							<div class="ps-1 pb-1"><a href="mailto:$Email">$Email</a></div>
						<% end_if %>
					</div>
				</div>
			<% end_loop %>
			<div class="clear" style="margin-bottom: 20px;"></div>
		<% end_if %>

		<% if Participant %>
			<% loop Participant %>
				<div class="row align-items-center- py-3 terminHolder <% if Even %>bg-primary bg-opacity-10<% end_if %>">
					<div class="col-4 col-md-3 col-lg-2 text-center lh-1 order-1">
				    	<div class="display-4 text-primary fw-normal">$Place</div>
						<div class="text-uppercase fw-normal">$PlaceTitle</div>
					</div>
					<div class="col-12 col-lg order-0 order-md-0 order-lg-3 ">
						<div class="flex-v-center h-100 text-center- text-lg-start">
							<% if $Link %>
								<a href="$Link" target="_blank" class="terminLink">
							<% end_if %>
								<span class=" text-primary- fw-normal">$Title</span>
							<% if $Link %>
								</a>
							<% end_if %>
						</div>
					</div>
					<div class="col-8 col-md-4 col-lg-3  order-3 order-md-3 order-lg-4">
						<div class="flex-v-center h-100 fw-normal justify-content-center- text-capitalize-">
							$Text
						</div>
					</div>
				</div>
			<% end_loop %>
		<% end_if %>
	</div>
<% end_loop %>