<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><h2>$PageSubtitle</h2><% end_if %>
			</div>
			<div class="col-12 ">
				<div class="row justify-content-center">
					<% cached 'Gallery', $ID, $AllChildren.max('LastEdited'), $AllChildren.count() %>
						<% loop AllChildren.sort("Sort") %>
							<div class="col-6 col-md-4 col-lg-3 text-center">
								<a href="$Link" class="fw-normal">
									$PreviewImage.FocusFill(350,200)
									$Title
								</a>
							</div>
						<% end_loop %>
					<% end_cached %>
				</div>
			</div>
		</div>
	</div>
</main>