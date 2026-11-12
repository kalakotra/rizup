<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center ">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12">
				<div class="row justify-content-center">
					<% loop Video %>
						<div class="col-12 col-md-6 py-3">
							<a href="http://www.youtube.com/watch?v=$YoutubeCode" data-fancybox class="videoLinkIcon">
								$Poster.FocusFill(640,400)
							</a>
						</div>
					<% end_loop %>
				</div>
			</div>
			<div class="col-12 <% if $SideBarView && $SideBarView.Widgets.Count>0 %>col-lg-8<% end_if %> py-3">
				<article>
					<div class="content">$Content</div>
				</article>
			</div>
			<% if $SideBarView && $SideBarView.Widgets.Count>0 %>
				<div class="col-12 col-lg-3 py-3">
					$SideBarView
				</div>
			<% end_if %>
		</div>
	</div>
</main>