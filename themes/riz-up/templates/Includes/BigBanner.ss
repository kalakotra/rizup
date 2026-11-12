<% if getMyBanner(2) %>
	<section>
		<div class="container">
			<div class="row py-3 py-lg-5">
				<div class="col-12 col-lg-8">
					<div id="BigBannerHolder" class="carousel slide "  data-bs-ride="carousel">
					    <div class="carousel-inner">
					        <% loop getMyBanner(2) %>
					        	<div class="carousel-item <% if First %>active<% end_if %>">
						            <div class="bannerSlide" style="background-image: url($Image.URL);">
						            	$Image
						            	<div class="bannerSlideText text-center">
						            		<div class="fw-bold fs-3 lh-sm text-white">
						            			$Title
						            		</div>
						            		<div class=" lh-sm text-white">
						            			$Text
						            		</div>
						            		<div class="fw-bold pt-3 fs-6">
						            			<a href="<% if LinkExtern %>$LinkExtern<% else %>$LinkIntern.Link<% end_if %>" class="text-warning stretched-link">$CallToAction</a>
						            		</div>
						            	</div>
					                </div>
					            </div>
					        <% end_loop %>
					    </div>
					</div>
				</div>
			</div>
		</div>
	</section>
<% end_if %>