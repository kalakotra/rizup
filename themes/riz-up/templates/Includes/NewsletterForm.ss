<% if ShowNewsletterForm='x' %>
<section class="NewsletterFormHolder" id="NewsletterFormHolder" style="background-image: url($SiteConfig.DefaultHeaderImage.ScaleWidth(1920).URL);">
    <div class="container">
    	<div class="row py-3 py-lg-5">
    		<div class="col-12 text-center py-3">
    			<div class="text-white fw-bolder fs-1">$SiteConfig.NewsletterFormTitle</div>
    			<div class="text-white fw-normal- fs-1">$SiteConfig.NewsletterFormSubtitle</div>
    			<div class="bg-warning headerTopLine d-inline-block"></div>
    		</div>
    		
    		<div class="col-12 text-center py-3">
    			$NewsletterForm
    		</div>
    	</div>
    </div>
</section>
<% end_if %>