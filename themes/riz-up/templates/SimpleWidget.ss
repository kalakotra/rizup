<div class="row pb-3 pb-lg-5">
	<div class="col-12">
		<div class="bg-warning headerTopLine"></div>
		<div class="h5 fw-bolder text-uppercase">$TopTitle</div>
		<div class="small widgetText">
			<% if $Text %><div class="pb-3">$Text</div><% end_if %>
			<% if LinkURL %>
				<a href="$LinkURL" class="btn btn-primary w-75 text-uppercase mb-3" <% if LinkURLExternal %>target="_blank"<% end_if %>>$LinkTitle</a>
			<% end_if %>
			<% if LinkURL2 %>
				<a href="$LinkURL2" class="btn btn-primary w-75 text-uppercase mb-3" <% if LinkURLExternal2 %>target="_blank"<% end_if %>>$LinkTitle2</a>
			<% end_if %>
			<% if LinkURL3 %>
				<a href="$LinkURL3" class="btn btn-primary w-75 text-uppercase mb-3" <% if LinkURLExternal3 %>target="_blank"<% end_if %>>$LinkTitle3</a>
			<% end_if %>
			<% if LinkURL4 %>
				<a href="$LinkURL4" class="btn btn-primary w-75 text-uppercase mb-3" <% if LinkURLExternal4 %>target="_blank"<% end_if %>>$LinkTitle4</a>
			<% end_if %>
			<% if LinkURL5 %>
				<a href="$LinkURL5" class="btn btn-primary w-75 text-uppercase mb-3" <% if LinkURLExternal5 %>target="_blank"<% end_if %>>$LinkTitle5</a>
			<% end_if %>
		</div>
	</div>
</div>