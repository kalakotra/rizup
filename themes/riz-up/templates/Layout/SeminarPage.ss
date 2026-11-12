<% if ClassName='SeminarTermin' %>
	<main>
		<div class="container py-3 py-lg-5">
			<div class="row justify-content-between">
				<div class="col-12 text-center pb-3 pb-lg-5">
					<h1>$Title</h1>
					
					<% if ClassName=SeminarTermin %>
						<div class="fs-3">$myDatum | $myStart - $myStop | 
						<% if $TerminOrt!='' %>
							$Top.strTolower($TerminOrt)
						<% else %>
							Online
						<% end_if %></div>
					<% end_if %>

					<% if ClassName=SeminarTermin %>
						<% if TerminStatus=abgesagt %>
							<p>Dieses Seminar musste leider abgesagt werden - bitte wählen Sie im Kalender einen alternativen Termin oder kontaktieren Sie uns für einen kostenlosen Einzelberatungstermin unter 02622/26&nbsp;3&nbsp;26-0</p>
						<% end_if %>
						<% if Ausgebucht %>
							<p>Dieses Seminar ist leider schon ausgebucht - bitte wählen Sie im Kalender einen alternativen Termin oder kontaktieren Sie uns für einen kostenlosen Einzelberatungstermin unter 02622/26&nbsp;3&nbsp;26-0</p>
						<% end_if %>
					<% end_if %>
				</div>
				<div class="col-12 col-lg-8 py-3 py-lg-5">
					<div class="fs-3 text-primary pb-3">$SeminarPage.Title</div>
					<article>
						<div class="content" data-info="$ID">$SeminarPage.Content</div>
					</article>

					<% if canSignUp %>
						<% if Workshop %>
						<% else %>
							<% if Ausgebucht %>
							<% else %>
								<a href="anmeldung/$DynamicsReadableID" class="btn btn-warning hover-primary">
									<% if Workshop %>Jetzt bewerben<% else %>Jetzt anmelden<% end_if %>
								</a>
							<% end_if %>
						<% end_if %>
					<% else %>
						<p><strong>Anmeldung erst ab $canSignUpDate möglich.</strong></p>
						<p>Wenn wir Sie an den Anmeldezeitpunkt für dieses Seminar erinnern dürfen, dann tragen Sie hier einfach Ihre E-Mail-Adresse ein.</p>
						<div class="hidexyz">
							$Top.remindeForm($ID, $canSignUpDate)
						</div>
					<% end_if %>

				</div>
				<div class="col-12 col-lg-3 py-3 py-lg-5">
					<% if AnsprechPartner %>
						<div class="row pb-3 pb-lg-5">
							<div class="col-12">
								<div class="bg-warning headerTopLine"></div>
								<div class="h5 fw-bolder text-uppercase">Noch Fragen?</div>
								<% if $AnsprechPartner.Picture %>$AnsprechPartner.Picture.FocusFill(200, 230)<% end_if %>
								<div class="small widgetText text-primary">
									<div class="py-3">
										$AnsprechPartner.fullName
										
										<% if Telefon>0 %>
											<br />T <a href="tel://{$Telefon}">$Telefon</a>
										<% else %>
											<% if AnsprechPartner.Telephone>0 %><br />T $AnsprechPartner.Telephone <% end_if %>
										<% end_if %>
										<% if AnsprechPartner.Mobil %>
											<br />M <a href="tel://{$AnsprechPartner.Mobil}">$AnsprechPartner.Mobil</a>
										<% end_if %>
									</div>
									<a href="mailto:<% if CustomEmail %>$CustomEmail<% else %>$AnsprechPartner.Email<% end_if %>" class="btn btn-primary w-75 text-uppercase"><% _t("ContactPersonWidget.WRITEEMAIL", "E-Mail schreiben") %></a>
								</div>
							</div>
						</div>
					<% end_if %>
					<% if $SideBarView && $SideBarView.Widgets.Count>0 %>$SideBarView<% end_if %>
					<% include TerminLocationMap %>
					<% if getMyBanner %>
						<div class=" py-3 py-lg-5">
							<div id="SmallBannerHolder" class="carousel slide"  data-bs-ride="carousel">
							    <div class="carousel-inner">
							        <% loop getMyBanner %>
							        	<div class="carousel-item <% if First %>active<% end_if %>">
							        		<% include SmallBannerTemplate %>
							            </div>
							        <% end_loop %>
							    </div>
							</div>
						</div>
					<% end_if %>

				</div>
			</div>
		</div>
	</main>
<% else %>
	<% include PageMainPart %>
<% end_if %>

<% if TerminList %>
<section class="bg-secondary">
	<div class="container">
		<div class="row py-3 py-lg-5 justify-content-center">
			<div class="col-12 text-center text-primary fs-3 py-3">
				Weitere Termine
			</div>
			<div class="col-12 col-lg-6 py-3">
				An folgenden Terminen können Sie dieses Seminar noch besuchen:
			</div>
			<div class="col-12 col-lg-4 py-3">
				<% loop TerminList %>
					<a href="$Top.Link('/showTermin')/{$ID}">
						$Start.Format(dd.MM.)<% if $Start.Format(dd.MM.) != $Stop.Format(dd.MM.) %> - $Stop.Format(dd.MM.)<% end_if %>
						<span class="text-body">
							<% if LocationPage %>
								$LocationPage.MenuTitle
							<% else %>
								$TerminOrt	
							<% end_if %>
						</span>
					</a>
					<br />
				<% end_loop %>
			</div>
		</div>
	</div>
</section>
<% end_if %>

<% if getNextTermineInLocation %>
	<section class="bg-primary bg-opacity-10">
		<div class="container">
			<div class="row py-3 py-lg-5 justify-content-center">
				<div class="col-12 text-center  py-3">
					<div class="text-primary fs-3">Weitere Seminare in Ihrer Umgebung</div>
					Die Teilnahme an allen hier angef&uuml;hrten Seminaren und Veranstaltungen ist kostenlos!
				</div>
				<% loop $getNextTermineInLocation %>
					<div class="col-12">
						<div class="row align-items-center- py-3 terminHolder">
							<div class="col-2 col-md-3 col-lg-1 text-center lh-1 order-1">
								<div class="">$Start.ShortMonth</div>
						    	<div class="fs-1 text-primary fw-bold">$Start.format(d)</div>
							</div>
							<div class="col-6 col-md-5 col-lg-2 order-2">
								<div class="flex-v-center h-100 fw-bold">$Start.Format(HH:mm) - $Stop.Format(HH:mm) Uhr</div>
							</div>
							<div class="col-12 col-lg order-0 order-md-0 order-lg-3 ">
								<div class="flex-v-center h-100 text-center text-lg-start">
									<a href="$Top.Link('/showTermin')/{$ID}" class="fw-bolder terminLink">$TerminTitle</a>
								</div>
							</div>
							<div class="col-3 col-md-4 col-lg-1  order-3 order-md-3 order-lg-4">
								<div class="flex-v-center h-100 fw-bold">
									$TerminOrt
								</div>
							</div>
						</div>
					</div>
				<% end_loop %>
			</div>
		</div>
	</section>
<% end_if %>