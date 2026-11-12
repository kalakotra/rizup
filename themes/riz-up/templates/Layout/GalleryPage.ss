<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-between">
			<div class="col-12 text-center pb-3 pb-lg-5">
				<h1>$Title</h1>
				<% if PageSubtitle %><div class="fs-5">$PageSubtitle</div><% end_if %>
			</div>
			<div class="col-12 ">
				<div class="row justify-content-center g-0">
					<% if GalleryFolder %>
						<% loop GalleryFolder.Children %>
							<% if ClassName.ShortName="Image" %>
								<div class="col-12 col-md-6 col-lg-3 col-xl-2">
									<a href="$Link" data-fancybox="gallery" class="d-block p-1">$FocusFill(250,120)</a>
								</div>
							<% end_if %>
						<% end_loop %>
					<% end_if %>
				</div>
			</div>
		</div>
	</div>
</main>