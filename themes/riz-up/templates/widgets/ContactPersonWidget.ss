<div class="row paddingB20">
	<div class="columns large-12 medium-12 small-12">
		<div class="yellowBlock text-left"></div>
		<h3 class="weight700 text-left paddingB10"><% if getLocale=en_US %>$WidgetTitle_en<% else %>$WidgetTitle<% end_if %></h3>
	</div>
	<div class="columns shrink">
		<img src="$AnsprechPartner.Picture.CroppedFocusedImage(250, 350).URL" width="100" alt="$AnsprechPartner.Picture.Title" />
	</div>
	<div class="columns">
		$AnsprechPartner.fullName
		<br />
		<% if Telefon>0 %>
			T <a href="tel://{$getTelephoneStriped}">$Telefon</a> <br />
		<% else %>
			<% if AnsprechPartner.Telephone>0 %>T $AnsprechPartner.Telephone <br /><% end_if %>
		<% end_if %>
		<% if AnsprechPartner.Mobil %>
			M $AnsprechPartner.Mobil<br>
		<% end_if %>
		
		<a href="mailto:<% if CustomEmail %>$CustomEmail<% else %>$AnsprechPartner.Email<% end_if %>" class="bluebutton width100"><% _t("ContactPersonWidget.WRITEEMAIL", "E-Mail schreiben") %></a>
	</div>
</div>