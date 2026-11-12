<div class="row pb-3 pb-lg-5">
	<div class="col-12">
		<div class="bg-warning headerTopLine"></div>
		<div class="h5 fw-bolder text-uppercase">$WidgetTitle</div>
		<% if $AnsprechPartner.Picture %>$AnsprechPartner.Picture.FocusFill(250, 350)<% end_if %>
		<div class="small widgetText text-primary">
			<div class="py-3">
				$AnsprechPartner.fullName
				
				<% if Telefon>0 %>
					<br />T <a href="tel://{$getTelephoneStriped}">$Telefon</a>
				<% else %>
					<% if AnsprechPartner.Telephone>0 %><br />T $AnsprechPartner.Telephone <% end_if %>
				<% end_if %>
				<% if AnsprechPartner.Mobil %>
					<br />M <a href="tel://{$AnsprechPartner.Mobil}">$AnsprechPartner.Mobil</a>
				<% end_if %>
			</div>
			<a href="mailto:<% if CustomEmail %>$CustomEmail<% else %>$AnsprechPartner.Email<% end_if %>" class="btn btn-primary w-75 text-uppercase"><% _t("ContactPersonWidget.WRITEEMAIL", "E-Mail schreiben") %></a>
		</div>
	</div>
</div>