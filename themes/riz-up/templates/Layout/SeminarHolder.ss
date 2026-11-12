<main>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-8 text-center pb-3 pb-lg-5">
				<h1>$ContentTitle</h1>
				<% if ContentSubtitle %><p>$ContentSubtitle</p><% end_if %>
			</div>
		</div>
	</div>
</main>
<% cached 'AllSeminars', $ID, $AllResults.max('LastEdited'), $AllResults.count() %>
	<% loop $AllResults.GroupedBy(MonthSort) %>
		<section class="<% if Odd %>bg-primary bg-opacity-10<% end_if %> terminMonth">
			<div class="container">
				<div class="row py-3 py-lg-5">
					<div class="col-12 text-center text-primary fs-3">
						$Top.getGermanMonth($MonthSort) 
					</div>
					<% loop $Children %>
						<% if $SeminarPage %>
							<div class="col-12">
								<div class="row align-items-center- py-3 terminHolder">
									<div class="col-2 col-md-3 col-lg-1 text-center lh-1 order-1">
										<div class="text-uppercase fw-normal">$Start.ShortMonth</div>
										<div class="display-2 text-primary fw-bold">$Start.format(d)</div>
									</div>
									<div class="col-6 col-md-5 col-lg-2 order-2">
										<div class="flex-v-center h-100 fw-normal justify-content-center">$Start.Format(HH:mm) - $Stop.Format(HH:mm) Uhr</div>
									</div>
									<div class="col-12 col-lg order-0 order-md-0 order-lg-3 ">
										<div class="flex-v-center h-100 text-center text-lg-start">
											<a href="$SeminarPage.Link('/showTermin')/{$ID}" class="fw-bolder terminLink">$TerminTitle</a>
										</div>
									</div>
									<div class="col-3 col-md-4 col-lg-1  order-3 order-md-3 order-lg-4">
										<div class="flex-v-center h-100 fw-normal justify-content-center text-capitalize">
											<% if $TerminOrt!='' %>
												$Top.strTolower($TerminOrt)
											<% else %>
												Online
											<% end_if %>
										</div>
									</div>
								</div>
							</div>
						<% end_if %>
					<% end_loop %>
				</div>
			</div>
		</section>
	<% end_loop %>
<% end_cached %>