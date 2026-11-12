<% if myFiles || ExternalLinkTitle %>
<div class="row pb-3 pb-lg-5">
	<div class="col-12">
		<div class="bg-warning headerTopLine"></div>
		<div class="h5 fw-bolder text-uppercase"><% _t("NoTopWidget.MoreInfo", "Weitere Informationen") %></div>
	</div>
	<div class="col-12">
		<% if myFiles %>
			<% loop myFiles %>
				<div class="pb-3 lh-1">
					<a href="$Me.URL" target="_blank" class="fs-xs" title="$Me.Title"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$Me.Title</span></a>
					<div class="ps-3 fs-xxs fw-normal text-uppercase">($Me.getExtension, $Me.getSize)</div>
				</div>
			<% end_loop %>
		<% end_if %>
		<% if ExternalLinkTitle %>
			<div class="pb-3 lh-1">
				<% if LinkAsButton %>
					<a href="$ExternalLink" target="_blank" class="btn btn-primary w-75">$ExternalLinkTitle</a>
				<% else %>
					<a href="$ExternalLink" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$ExternalLinkTitle</span></a>
				<% end_if %>
			</div>
		<% end_if %>

		<% if ExternalLinkTitle2 %>
			<div class="pb-3 lh-1">
				<% if LinkAsButton2 %>
					<a href="$ExternalLink2" target="_blank" class="btn btn-primary w-75">$ExternalLinkTitle2</a>
				<% else %>
					<a href="$ExternalLink2" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$ExternalLinkTitle2</span></a>
				<% end_if %>
			</div>
		<% end_if %>

		<% if ExternalLinkTitle3 %>
			<div class="pb-3 lh-1">
				<% if LinkAsButton3 %>
					<a href="$ExternalLink3" target="_blank" class="btn btn-primary w-75">$ExternalLinkTitle3</a>
				<% else %>
					<a href="$ExternalLink3" target="_blank" class="fs-xs"><i class="fas fa-chevron-right fs-xxs"></i><span class="fw-normal ps-2">$ExternalLinkTitle3</span></a>
				<% end_if %>
			</div>
		<% end_if %>
	</div>
</div>
<% end_if %>