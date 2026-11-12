<% cached 'Navigation', $ID, $List('SilverStripe\CMS\Model\SiteTree').max('LastEdited'), $List('SilverStripe\CMS\Model\SiteTree').count() %>
<nav class="primary">
	<ul class="nav justify-content-between animatedMenu">
        <% loop $Menu(1) %>
			<li class="$LinkingMode nav-item <% if First %>ps-0<% end_if %>">
				<a href="$Link" title="$Title.XML" class="nav-link fw-normal">$MenuTitle.XML</a>
				<% if Children %>
					<ul class="subMenu">
						<% loop Children %>
							<li>
								<a href="$Link" title="$Title.XML" >$MenuTitle.XML</a>
							</li>
						<% end_loop %>
					</ul>
				<% end_if %>
			</li>
		<% end_loop %>
	</ul>
</nav>
<% end_cached %>