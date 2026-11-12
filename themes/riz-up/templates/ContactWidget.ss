<div class="row pb-3 pb-lg-5">
	<div class="col-12">
		<div class="bg-warning headerTopLine"></div>
		<div class="h5 fw-bolder text-uppercase">Kontakt</div>
		<% if Text %><p>$Text</p><% end_if %>
		<div class="pb-3">
			<select id="contactWidgetRegionDD" class="form-select" aria-label="Contact Widget Location">
				<option selected data-url="">Bitte wählen Sie Ihren Bezirk</option>
				<% loop $myContactRegion %>
					<option value="$ID" data-url="$Link">$Title</option>
				<% end_loop %>
			</select>
		</div>
		<a href="kontakt/" class="btn btn-primary w-100"><% _t("ContactWidget.GetAppointmentTermin", "Beratungstermin vereinbaren") %></a>
	</div>
</div>