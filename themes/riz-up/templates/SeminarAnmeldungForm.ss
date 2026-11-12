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
			<div class="col-12">
				<% loop $Fields.exclude("Name", "SecurityID").exclude("Name", "onlineTermin").exclude("Name", "Subject").exclude("Name", "begleitdesc").exclude("Name", "AnzahlBegleitpersonen").exclude("Name", "TerminID") %>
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
			<div class="col-12">
				$Fields.dataFieldByName(onlineTermin).Fieldholder
			</div>
			<div class="col-12">
				<% loop $Actions %>
					$Field
				<% end_loop %>
			</div>
		</div>
	</fieldset>
	
	$Fields.dataFieldByName(SecurityID)
	$Fields.dataFieldByName(TerminID)
</form>