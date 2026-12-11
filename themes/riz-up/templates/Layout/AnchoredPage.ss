<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 pb-3 pb-lg-5">
				<h1 data-aicheck>$Title</h1>
			</div>
			<div class="col-12 <% if $SideBarView && $SideBarView.Widgets.Count>0 %>col-lg-8<% end_if %>">
				<div class="row" data-aicheck>
					<% if Picture %>
						<div class="col-12 col-lg-4 py-3">
							$Picture.ScaleMaxWidth(350)
						</div>
					<% end_if %>
					<% cached 'PageAnchor', $ID, $PageAnchor.max('LastEdited'), $PageAnchor.count(), $LastEdited %>
						<div class="col-12 <% if Picture %>col-lg-8<% end_if %> py-3">
							<ul class="anchorLinks">
								<% loop PageAnchor %>
									<li>
										<a href="{$Top.Link}#anchor_$ID" class="<% if SubAnchor %>fs-xxs ps-3<% else %>fs-xs<% end_if %>">
											<i class="fas fa-chevron-right fs-xxs"></i>
											<span class="fw-normal ps-2">$Title</span>
										</a>
									</li>
								<% end_loop %>
							</ul>
						</div>
						<div class="col-12 py-3">
							<% include PageAnchorsHolder %>
						</div>
					<% end_cached %>
				</div>
				
			</div>
			
			<div class="col-12 col-lg-3">
				<% if $SideBarView && $SideBarView.Widgets.Count>0 %>$SideBarView<% end_if %>
				<% if ClassName=LocationPage %>
					<% loop Location %>
						<% loop LocationOffice.exclude("Invisible", "1") %>
							<div class="SideLocationOffice mb-3 bg-primary bg-opacity-10" style="background-image: url($Image.URL);">
								<div class="row align-items-end h-100">
									<div class="col-12">
										<div class="p-2 bg-primary text-white fw-normal text-center lh-sm">
											<div class="fs-xxs">{$SqM}, ab $FreeFrom.format("dd.MM.y")</div>
											$Title
										</div>
									</div>
								</div>
							</div>
						<% end_loop %>
					<% end_loop %>
				<% end_if %>
			</div>
			
		</div>
	</div>
</main>