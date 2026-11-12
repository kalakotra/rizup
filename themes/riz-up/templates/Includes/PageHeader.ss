<% if getHomeSlider && ClassName='HomePage' %>
    <section>
        <div id="homeSlider" class="carousel slide carousel-fade"  data-bs-ride="carousel">
            <% if CarouselIndicator=1 %>
                <div class="carousel-indicators">
                    <% loop CarouselLoop %>
                        <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="$Pos(0)" <% if isFirst %>class="active" aria-current="true"<% end_if %> aria-label="Slide $Pos(1)"></button>
                    <% end_loop %>
                </div>
            <% end_if %>
            <div class="carousel-inner">
                <% loop getHomeSlider %>
                    <div class="carousel-item <% if isFirst %>active<% end_if %> "  >
                        <a <% if Youtubecode %>
                                href="$Youtubecode"
                            <% else %>
                                href="$Page.Link"
                            <% end_if %> 
                            <% if Youtubecode || OpenInNewWindow %>target="_blank" rel="noopener"<% end_if %>
                            class="stretched-link">
                            <picture>
                                <% if $MobileImage %>
                                    <source media="(max-width:768px)" srcset="$MobileImage.URL">
                                <% end_if %>
                                <source media="(max-width:992px)" srcset="$Image.FocusFill(992, 655).URL">
                                <source media="(max-width:1200px)" srcset="$Image.FocusFill(1200, 655).URL">
                                $Image.FocusFill(1920, 655).LazyLoad(false)
                            </picture>
                        </a>
                        <% if NoLines!=1 %>
                            <div class="sliderLines">
                                ¸<div><img src="$themedResourceURL('/images/noe_logo_transparent.png')" alt="NOE Logo" /></div>
                            </div>
                        <% end_if %>
                    </div>
                <% end_loop %>
            </div>
            <% if getHomeSlider.count > 1 %>
                <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            <% end_if %>
        </div>
    </section>
<% else %>
    <section class="pageHeader">
    	<% if HeaderImage %>
    		<picture>
                <% if $HeaderImageMobile %>
                    <source media="(max-width:768px)" srcset="$HeaderImageMobile.URL">
                <% end_if %>
                <source media="(max-width:992px)" srcset="$HeaderImage.FocusFill(992, $HeaderImage.Height).URL">
                <source media="(max-width:1200px)" srcset="$HeaderImage.FocusFill(1200, $HeaderImage.Height).URL">
                $HeaderImage.ScaleWidth(1920)
            </picture>
    	<% else %>
    		<picture>
                <% if $SiteConfig.DefaultHeaderImageMobile %>
                    <source media="(max-width:768px)" srcset="$SiteConfig.DefaultHeaderImageMobile.URL">
                <% end_if %>
                <source media="(max-width:992px)" srcset="$SiteConfig.DefaultHeaderImage.FocusFill(992, $SiteConfig.DefaultHeaderImage.Height).URL">
                <source media="(max-width:1200px)" srcset="$SiteConfig.DefaultHeaderImage.FocusFill(1200, $SiteConfig.DefaultHeaderImage.Height).URL">
                $SiteConfig.DefaultHeaderImage.ScaleWidth(1920)
            </picture>
    	<% end_if %>
    </section>
<% end_if %>