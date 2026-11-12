<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12 <% if $SideBarView.Widgets.Count>0 || Banner.Filter("Size", "1").count>0 %>col-lg-8<% end_if %>">
				<article>
					<div class="content">$Content</div>
				</article>
			</div>
			<% if $SideBarView.Widgets.Count>0 || getMyBanner.count>0 %>
				<div class="col-12 col-lg-3">
					$SideBarView
					<% include SmallBanner %>
				</div>
			<% end_if %>
		</div>
	</div>
</main>