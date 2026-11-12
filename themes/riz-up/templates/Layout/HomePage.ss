<section>
	<div class="container-fluid">
		<div class="row py-3">
			<% loop HomeTeaser.exclude('Inactive', '1') %>
				<div class="<% if WideBox %>col-12 col-md-6 <% else %>col-12 col-md-12 col-lg-3<% end_if %> py-3">
					<div class="teaserBlock">
						<a href="$LinkURL" class="stretched-link" <% if OpenInNewWindow %>target="_blank"<% end_if %> >
							<% if WideBox %>$Image.FocusFill(960,320)<% else %>$Image.FocusFill(480,320)<% end_if %>
						</a>
						<% if HideTitle %><% else %>
							<div>
								<% if SubTitle %><span class="d-none d-md-block">$SubTitle</span><br /><% end_if %>
								$Title
							</div>
						<% end_if %>
					</div>
				</div>
			<% end_loop %>
		</div>
	</div>
</section>

<% if YellowBox2Text %>
	<section class="py-3 bg-warning- bg-light-">
		<div class="container">
			<div class="row py-3 py-lg-5 text-primary- justify-content-between">
				<div class="col-6 col-lg-3 py-3 order-2 order-lg-1">
					<div>$YellowBox2Image1.FocusFill(400,500)</div>
					<div class="pt-3">
						$YellowBox2Signature1.ScaleMaxWidth(350)
					</div>
					<strong>$YellowBox2Signature1Title</strong>
					<br />
					$YellowBox2Signature1Subtitle
				</div>
				<div class="col-12 col-lg-5 py-3 order-1 order-lg-2">
					$YellowBox2Text
				</div>
				<div class="col-6 col-lg-3 py-3 order-3">
					<div>$YellowBox2Image2.FocusFill(400,500)</div>
					<div class="pt-3">
						$YellowBox2Signature2.ScaleMaxWidth(350)
					</div>
					<strong>$YellowBox2Signature2Title</strong>
					<br />
					$YellowBox2Signature2Subtitle
				</div>
			</div>
		</div>
	</section>
<% end_if %>

<section>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 text-center fs-1 text-primary">
				<div class="fw-bolder">Seminare & Veranstaltungen</div>
				<div class="">
					Hier finden Sie die nächsten kostenlosen Termine
				</div>
				<div class="bg-warning headerTopLine d-inline-block"></div>
			</div>
			<div class="w-100"></div>
			<% cached 'HomeTermins', $ID, $getNextTermine(6).max('LastEdited'), $LastEdited %>
				<% loop getNextTermine(6) %>
					<div class="col-12 col-lg-6 col-xl-4 py-3">
						<div class="row py-3">
							<div class="col-3 text-center lh-1">
								<div class="text-uppercase ">$Start.ShortMonth</div>
								<div class="display-5 text-primary fw-bold">$Start.format(d)</div>
							</div>
							<div class="col-9">
								<a href="$SeminarPage.Link('/showTermin')/{$ID}" class="fw-bolder terminLink lh-1">
									$TerminTitle
									<br />
									<span class="fw-normal text-body fs-6 d-inline-block pt-2">$TerminOrt</span>
									<br />
									<span class="fw-normal text-body fs-6 lh-1">$Start.Format(HH:mm) - $Stop.Format(HH:mm) Uhr</span>
								</a>
							</div>
						</div>
					</div>
				<% end_loop %>
			<% end_cached %>
			<div class="col-12 py-3 text-center">
				<a href="$getSeminarHolderLink" class="btn btn-primary">ALLE ANZEIGEN</a>
			</div>
		</div>
	</div>
</section>
<section class="py-3">
	<div class="bg-warning">
		<div class="container">
			<div class="row py-3 py-lg-5 text-primary">
				<div class="col-12 text-center fs-1 ">
					<div class="fw-bolder">$YellowBoxTitle</div>
					<div class="">
						$YellowBoxSubtitle
					</div>
					<div class="bg-warning headerTopLine d-inline-block"></div>
				</div>
				<div class="col-12 col-lg-4 text-center fw-bolder">
					<div class="display-3 fw-bold">$YellowBoxNumber1</div>
					$YellowBoxNumber1Title
				</div>
				<div class="col-12 col-lg-4 text-center fw-bolder">
					<div class="display-3 fw-bold">$YellowBoxNumber2</div>
					$YellowBoxNumber2Title
				</div>
				<div class="col-12 col-lg-4 text-center fw-bolder">
					<div class="display-3 fw-bold">$YellowBoxNumber3</div>
					$YellowBoxNumber3Title
				</div>
			</div>
		</div>
	</div>
</section>
<section class="py-3">
	<div class="bg-primary">
		<div class="container">
			<div class="row py-3 py-lg-5 text-primary">
				<div class="col-12 text-center fs-1 text-white">
					<div class="fw-bolder">Presse &amp; News</div>
					<div class="">
						Hier finden Sie unsere Pressemeldungen &amp; News zum Downloaden.
					</div>
					<div class="bg-warning headerTopLine d-inline-block"></div>
				</div>
				<% cached 'HomePresse', $ID, $lastPresse.max('LastEdited'), $LastEdited %>
					<% loop lastPresse %>
						<div class="col-12 col-lg-6 py-3">
							<div class="row py-3" data-info="$ID">
								<div class="col-3 text-center lh-1 text-white opacity-75">
									<div class="text-uppercase">$myMonth</div>
									<div class="display-5 fw-bold">$Datum.format(d)</div>
								</div>
								<div class="col">
									<% if ExternalLink %>
										<a href="$ExternalLink" target="_blank" class="fw-normal terminLink text-white">
											$Title
										</a>
									<% end_if %>

									<% if PDF %>
										<a href="$PDF.URL" target="_blank" class="fw-normal terminLink text-white">
											$Title
										</a>
									<% end_if %>

									<% if FotoDownload %>
										<a href="$FotoDownload.URL" target="_blank" class="fw-normal terminLink text-white">
											$FotosCaption
										</a>
									<% end_if %>
								</div>
							</div>
						</div>
					<% end_loop %>
				<% end_cached %>
				<div class="col-12 py-3 text-center">
					<a href='$getMyClass("PressPage").sort("PressYear DESC").limit(1).First().Link' class="btn btn-warning text-primary">ALLE ANZEIGEN</a>
				</div>
			</div>
		</div>
			<div class="columns large-12 medium-12 small-12 text-center paddingB30">
				<a href="https://www.riz-up.at/presse-und-news" class="yellowButton animated">ALLE ANZEIGEN</a>
			</div>
		</div>
	</div>
	<div class="pb-3"></div>
</section>