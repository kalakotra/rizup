<div class="row pb-3 pb-lg-5">
	<div class="col-12">
		<div class="bg-warning headerTopLine"></div>
		<div class="h5 fw-bolder text-uppercase">$WidgetTitle</div>
	</div>
	<div class="col-12 fw-normal lh-1- text-primary">
		<% if LocationTitle %>
			<div class="pb-3">$LocationTitle</div>
		<% end_if %>

		$LocationAddress
		<br />
		<% if $LocationAdditionalAddress %>
			$LocationAdditionalAddress
			<br />
		<% end_if %>
		$LocationCity
		<br />
		T <a href="tel://{$LocationTelephone}">$LocationTelephone</a>
		<% if LocationFax %>
			<br />
			F $LocationFax
		<% end_if %>
		<br /><br />
		<div class="$CustomClass">
			<% if GoogleMapsURL %>
				<iframe
					width="270"
					height="200"
					frameborder="0" style="border:0"
					src="https://www.google.com/maps/embed/v1/place?key=AIzaSyCOgIMFQZbRpM3tKv1KPODKMy7An749I64
					&q=$GoogleMapsURL">
				</iframe>
			<% else %>
				<% if LocationAddress %>
					<iframe class="widgetMapIframe gida-dummy gida-dummy-maps" width="270" height="200" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" data-src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=de&amp;geocode=&amp;q=$LocationAddress,$LocationCity&amp;aq=0&amp;oq=$LocationAddress&amp;ie=UTF8&amp;hq=&amp;hnear=$LocationAddress,$LocationCity&amp;t=m&amp;z=5&amp;output=embed&amp;&amp;iwloc="></iframe>
				<% end_if %>
			<% end_if %>
		</div>
	</div>
</div>