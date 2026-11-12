<% cached 'Locations', $ID, $Location.max('LastEdited'), $Location.count(), $LastEdited %>
	<main>
		<div class="container py-3 py-lg-5">
			<div class="row justify-content-center">
				<div class="col-12 pb-3 pb-lg-5 text-center">
					<h1>$Title</h1>
				</div>
				<div class="col-12 col-lg-4 text-end">
					Standorte filtern: 
				</div>
				<div class="col-12 col-lg-4">
					<select id="locationFilter" class="marginB0">
						<option value="">Bitte wählen</option>
						<% loop Location %>
							<option value="#LocationListHolder_$ID">$City</option>
						<% end_loop %>
					</select>
				</div>
			</div>
		</div>
	</main>

	<% loop Location %>
		<section class="py-3 py-lg-5 <% if Odd %>bg-primary bg-opacity-10<% end_if %> LocationListHolder" id="LocationListHolder_$ID">
			<div class="container">
				<div class="row align-items-center justify-content-between">
					<div class="col-12 col-md-6 col-lg-4 py-3 text-center text-primary">
						<b>$Title</b>
						<br />
						$City
						<br />
						$Address

						<% if Telephone %>
							<br />
							T <a href="tel://$Telephone">$Telephone</a>
						<% end_if %>
						<% if Fax %>
							<br />
							F $Fax
						<% end_if %>
						<% if Mail %>
							<br />
							M $Mail
						<% end_if %>
						<% if Text %>
							<br />
							$Text
						<% end_if %>
					</div>
					<div class="col-12 col-md-6 col-lg-7 py-3">
						<% if LocationMapImage %>
							<a href="https://maps.google.com/maps/place/$Address,$City" target="_blank" rel="noopener">$LocationMapImage.CroppedImage(600,200)</a>
						<% else %>
							<iframe class="widgetMapIframe gida-dummy gida-dummy-maps" width="100%" height="300" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" data-src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=de&amp;geocode=&amp;q=$Address,$City&amp;aq=0&amp;oq=$Address&amp;ie=UTF8&amp;hq=&amp;hnear=$Address,$City&amp;t=m&amp;z=11&amp;output=embed&amp;&amp;iwloc="></iframe>
						<% end_if %>
					</div>
				</div>
			</div>
		</section>
	<% end_loop %>
<% end_cached %>