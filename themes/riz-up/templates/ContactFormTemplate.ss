<form $AttributesHTML>
	<% if $Message %>
	<p id="{$FormName}_error" class="message $MessageType">$Message</p>
	<% else %>
	<p id="{$FormName}_error" class="message $MessageType" style="display: none"></p>
	<% end_if %>
	<fieldset>
		<% if $Legend %><legend>$Legend</legend><% end_if %>
		$Fields.dataFieldByName(Subject).Fieldholder
		<div class="row">
			<div class="col-12 col-lg-6">
				<% loop $Fields.exclude("Name", "Text").exclude("Name", "SecurityID").exclude("Name", "Thema").exclude("Name", "Subject") %>
					<div class="row align-items-center fs-xs py-2">
						<div class="col-12 col-md-3">
							$Title
						</div>
						<div class="col-12 col-md-9">
							$Field
						</div>
					</div>
				<% end_loop %>
			</div>
			<div class="col-12 col-lg-6 d-lg-flex flex-column">
				<div class="row flex-grow-1">
					<div class="col-12 align-self-start">
						<div class="row align-items-center fs-xs py-2">
							<div class="col-12 col-md-3">
								$Fields.dataFieldByName(Thema).Title
							</div>
							<div class="col-12 col-md-9">
								$Fields.dataFieldByName(Thema).Field
							</div>
						</div>
					</div>
					<div class="col-12 h-75">
						<div class="row align-items-center- fs-xs py-2 h-100">
							<div class="col-12 col-md-3">
								$Fields.dataFieldByName(Text).Title
							</div>
							<div class="col-12 col-md-9">
								$Fields.dataFieldByName(Text).Field
							</div>
						</div>
					</div>
					<div class="col-12 align-self-end py-2">
						<% loop $Actions %>
							$Field
						<% end_loop %>
					</div>
				</div>
				
			</div>
		</div>
	</fieldset>
	
	$Fields.dataFieldByName(SecurityID)
</form>