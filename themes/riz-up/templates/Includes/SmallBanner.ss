<% if getMyBanner %>
	<div class=" py-3 py-lg-5">
		<div id="SmallBannerHolder" class="carousel slide"  data-bs-ride="carousel">
		    <div class="carousel-inner">
		        <% loop getMyBanner %>
		        	<div class="carousel-item <% if First %>active<% end_if %>">
			            <% include SmallBannerTemplate %>
		            </div>
		        <% end_loop %>
		    </div>
		</div>
	</div>
<% end_if %>