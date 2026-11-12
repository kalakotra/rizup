<div class="row paddingB20">
	<div class="columns large-12 medium-12 small-12">
		<div class="yellowBlock text-left"></div>
		<h3 class="weight700 text-left paddingB0"><% _t("NoTopWidget.MoreInfo", "Weitere Informationen") %></h3>
	</div>
	<div class="columns">
		<% if allFiles %>
			<% loop allFiles %>
				<div class="additionalLinkHolder">
					<a href="$Me.URL" target="_blank" class="additionalLink weight600">$Me.Title</a><br />
					<span class="left15">($Me.getExtension, $Me.getSize)</span><br />
				</div>
			<% end_loop %>
		<% end_if %>
		<% if ExternalLinkTitle %>
			<div class="additionalLinkHolder"><a href="$ExternalLink" target="_blank" class="additionalLink weight600">$ExternalLinkTitle</a></div>
		<% end_if %>
	</div>
</div>