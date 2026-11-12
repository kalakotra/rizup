<div class="bannerSlide pt-3 pt-lg-5" style="background-image: url($Image.URL);">
	$Image
	<div class="bannerSlideText text-center">
		<div class="fw-bold fs-3 lh-sm text-white">
			$Title
		</div>
		<div class=" lh-sm text-white">
			$Text
		</div>
		<div class="fw-bold pt-3 fs-6">
			<a href="<% if LinkExtern %>$LinkExtern<% else %>$LinkIntern.Link<% end_if %>" class="text-warning stretched-link">$CallToAction</a>
		</div>
	</div>
</div>