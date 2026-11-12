<main class="bg-primary bg-opacity-10">
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-8 text-center pb-3 pb-lg-5">
				<h1>$LandPlanTitle</h1>
				<div class="fs-5">$LandPlanText</div>
			</div>
			<div class="col-12 col-lg-8 pb-3 pb-lg-5">
				<div class="p-3 bg-white h-100 d-none d-md-block text-center rounded-5">
					Bitte w&auml;hlen Sie Ihren Bezirk &uuml;ber die Karte oder die Selectbox aus:<br >
					<select name="bezirk" id="bezirk" class="decorateme" onchange="window.location.href=this.value;">
						<option>Bitte wählen Sie Ihren Bezirk</option>
						<% loop Children %>
							<option value="$Link" >$Title</option>
						<% end_loop %>
					</select>
					<br /><br />
					<img src="$themedResourceURL('/images/maps/karte.png')" usemap="#Map" id="mapImage" alt="" class="mt-3" />
				</div>
				<div class="p-3 bg-white h-100 d-md-none rounded-5">
					Bitte w&auml;hlen Sie Ihren Bezirk:
					<% loop Children %>
						<a href="$Link" class="btn btn-primary m-2">$MenuTitle</a>
					<% end_loop %>
				</div>
			</div>
			<div class="col-12 col-lg-3 pb-3 pb-lg-5">
				<div class="p-3 bg-white h-100 rounded-5">
					<div class="h3 ">RIZ UP Zentrale</div>
					<b>riz up Niederösterreichs Gründeragentur GmbH</b>
					<br />
					Prof. Dr. Stephan Koren Stra&szlig;e 10
					<br />
					2700 Wiener Neustadt
					<br />
					T <a href="tel://+43262226326">+43 2622 26326</a>
					<br />
					<br />
					<iframe class="widgetMapIframe gida-dummy gida-dummy-maps" width="265" height="250" style="padding-bottom: 50px;" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" data-src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=de&amp;geocode=&amp;q=Prof. Dr. Stephan Koren Stra&szlig;e 10,2700 Wiener Neustadt&amp;aq=0&amp;oq=Prof. Dr. Stephan Koren Stra&szlig;e 10&amp;ie=UTF8&amp;hq=&amp;hnear=Prof. Dr. Stephan Koren Stra&szlig;e 10,2700 Wiener Neustadt&amp;t=m&amp;z=11&amp;output=embed&amp;&amp;iwloc="></iframe>
				</div>
			</div>
		</div>
	</div>
</main>
<!-- Formular
<section>
	<div class="container py-3 py-lg-5">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-8 text-center pb-3 pb-lg-5">
				<div class="h1">
					$FormularTitle
				</div>
				<div class="fs-5">
					$FormularText
				</div>
			</div>
			<div class="col-12">
				<div
				data-form-id='43194423-d888-f011-b4cc-000d3a68644d'
				data-form-api-url='https://public-eur.mkt.dynamics.com/api/v1.0/orgs/1a64e947-1137-f011-9a42-000d3a248d49/landingpageforms'
				data-cached-form-url='https://assets1-eur.mkt.dynamics.com/1a64e947-1137-f011-9a42-000d3a248d49/digitalassets/forms/43194423-d888-f011-b4cc-000d3a68644d' ></div>
				<script src = 'https://cxppusa1formui01cdnsa01-endpoint.azureedge.net/eur/FormLoader/FormLoader.bundle.js' ></script>
			</div>
		</div>
	</div>
</section>
 -->



<map name="Map" id="Map">
<area href="kontakt/amstetten<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="46,204,55,207,74,226,79,221,83,222,100,217,104,210,117,207,123,214,123,239,130,237,128,244,129,249,120,252,123,258,109,262,103,261,97,267,90,271,81,272,75,267,68,273,68,281,60,281,40,268,32,255,33,243,39,237,36,233,35,226,39,209" data-pic="amstetten" />
<area href="kontakt/amstetten<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="112,274,107,272,105,275,97,276,97,286,97,293,92,296,86,301,77,306,76,315,79,321,80,331,85,338,95,335,99,337,98,333,103,328,98,324,111,312,117,298,121,295,125,291,125,286,119,289,116,285,116,280,117,276" data-pic="amstetten" />
<area href="kontakt/waidhofen-ybbs<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="64,282,73,287,80,285,79,289,86,299,92,293,96,289,95,283,96,275,104,275,106,271,107,266,102,264,93,269,84,273,78,270,71,271" data-pic="waidhofen_ybbs" />
<area href="kontakt/scheibbs<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="135,238,129,252,122,261,113,266,116,274,122,279,121,285,125,284,129,290,124,297,118,308,113,315,106,325,104,335,107,343,115,343,121,337,132,334,140,337,152,334,162,331,163,318,156,314,156,307,167,302,178,297,184,294,179,285,173,282,172,274,173,262,174,251,161,239,150,234,142,234" data-pic="scheibbs" />
<area href="kontakt/lilienfeld<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="185,298,174,302,165,305,159,310,165,315,167,322,176,325,183,317,192,314,199,319,200,326,205,323,209,329,216,331,217,336,234,336,237,328,233,323,238,318,236,312,237,302,243,294,247,297,253,292,260,287,267,285,276,283,281,273,282,268,290,270,292,265,290,259,282,257,278,253,271,252,263,252,255,250,248,249,241,251,232,252,226,252,222,258,223,265,219,268,216,273,214,276,209,280,204,282,204,288,198,292,194,296" data-pic="lilienfeld" />
<area href="kontakt/neunkirchen" shape="poly" coords="238,309,240,317,236,323,240,328,236,336,237,343,243,346,247,349,252,346,255,361,258,367,266,364,274,370,277,382,285,384,288,390,294,393,302,396,308,397,313,403,316,400,318,393,322,394,326,400,328,410,330,405,330,397,326,388,327,383,333,384,334,389,336,382,331,377,332,372,335,364,337,358,338,351,338,346,330,345,329,342,336,338,334,336,329,337,327,333,332,330,326,325,313,323,304,322,297,322,289,321,283,320,279,321,273,326,266,328,264,323,264,318,264,313,260,315,255,316,253,312,253,308,245,307" data-pic="neunkirchen" />
<area href="kontakt/wiener-neustadt<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="329,333,332,340,336,336,343,332,348,323,352,321,352,315,353,310,346,309,341,305,337,308,338,320,338,325" data-pic="wrneustadt" />
<area href="kontakt/wiener-neustadt-land<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="281,282,272,287,263,289,255,294,248,299,244,298,238,302,245,304,253,306,258,307,263,312,269,316,270,323,275,321,283,316,291,315,297,315,304,317,315,317,323,321,330,323,337,329,338,334,340,340,341,347,341,355,338,365,336,375,338,383,337,390,333,391,332,398,331,407,328,414,332,422,342,421,349,415,355,411,361,404,362,393,359,386,361,374,367,369,368,364,366,355,359,354,355,344,354,327,351,320,356,319,362,325,367,319,371,311,367,306,370,299,361,298,355,297,346,296,337,300,328,302,318,302,312,301,304,298,303,293,303,289,299,287,291,292,289,289,288,284" data-pic="wrneustadtland" />
<area href="kontakt/baden<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="303,234,284,251,294,257,297,265,295,271,287,273,284,276,286,280,294,281,297,284,304,285,309,291,309,297,320,297,331,297,337,294,346,292,361,293,374,296,372,302,376,301,379,294,382,288,392,284,398,278,398,269,392,265,384,275,370,272,360,264,355,264,342,265,331,260,325,254,320,254,313,248,308,241,307,235" data-pic="baden" />
<area href="kontakt/bruck-leitha<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="475,226,468,228,460,234,451,237,439,241,433,238,420,242,415,247,409,253,398,258,395,263,400,269,401,276,398,285,401,291,406,300,415,289,423,279,428,280,428,268,438,265,451,262,452,256,462,250,469,254,473,259,477,263,481,251,474,245,478,241,484,242,491,238" data-pic="bruck_leitha" />
<area href="kontakt/moedling<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="332,228,325,236,317,235,312,239,318,247,324,250,333,255,342,259,350,261,357,262,367,264,374,269,376,254,372,242,363,239,346,240,338,238,338,231" data-pic="moedling" />
<area href="kontakt/mistelbach<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="385,178,396,181,403,183,415,183,416,176,409,167,404,161,400,152,407,144,415,139,421,125,424,113,424,104,442,102,465,103,459,80,425,78,410,65,397,57,383,59,375,75,369,78,345,77,341,96,349,100,354,108,359,114,366,111,372,115,374,121,377,129,381,133,383,140,380,151,382,161,378,166" data-pic="mistelbach" />
<area href="kontakt/korneuburg<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="350,174,366,182,381,181,374,168,378,158,375,152,379,141,374,132,369,124,365,116,357,121,353,126,344,122,339,130,337,140,335,148,323,148,315,145,308,146,308,155,304,161,304,168,304,172,314,173,321,176,325,178,331,174,339,175" data-pic="korneuburg" />
<area href="kontakt/hollabrunn<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="310,140,322,143,331,145,337,136,338,126,344,119,352,124,357,118,346,104,338,98,343,78,302,66,280,41,265,39,260,49,272,53,282,61,284,69,278,77,274,81,275,87,283,90,293,94,291,101,291,112,275,113,273,119,264,119,263,127,266,134,271,139,288,139,296,139" data-pic="hollabrunn" />
<area href="kontakt/tulln<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="268,143,306,144,302,161,300,171,309,175,321,177,328,182,341,177,351,180,345,186,336,196,323,201,312,206,304,214,298,207,293,202,285,201,280,205,276,197,274,188,267,184,274,179,277,172,268,171,261,166,263,153" data-pic="tulln" />
<area href="kontakt/st-poelten-stadt<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="230,209,226,222,231,226,229,232,238,241,243,237,241,233,240,227,243,223,244,217,250,219,258,211,256,209,257,203,254,201,245,201,242,205" data-pic="stpoelten" />
<area href="kontakt/st-poelten-land<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="187,295,195,291,202,285,204,279,212,275,217,266,219,258,226,250,237,250,253,246,264,248,277,249,287,249,291,241,298,234,302,225,299,213,291,205,284,207,275,206,272,199,272,194,266,186,264,182,272,177,262,171,255,170,248,175,241,183,236,185,227,183,222,186,221,194,217,200,209,205,207,213,207,221,211,228,219,231,219,238,210,244,206,249,198,258,192,262,185,264,178,267,176,273,178,278,178,282,185,284" data-pic="stpoeltenland" />
<area href="kontakt/melk<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="122,210,125,214,125,238,135,233,143,229,154,230,163,235,169,242,177,247,179,251,176,259,176,266,185,262,199,255,206,247,212,237,212,232,205,224,204,212,208,203,215,196,219,187,207,187,201,186,199,199,178,198,181,186,184,180,175,174,165,178,153,183,144,182,137,176,128,171,123,174,120,182,127,184,128,199" data-pic="melk" />
<area href="kontakt/krems-stadt<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="184,178,182,194,198,196,200,183,226,182,237,179,246,173,259,163,262,151,262,137,257,123,251,120,236,121,228,108,220,110,212,113,207,110,207,116,201,118,191,116,187,109,186,121,185,132,187,138,181,142,187,152,193,158,196,164,186,167,177,170" data-pic="krems" />
<area href="kontakt/zwettl<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="98,122,115,132,116,139,107,147,119,156,121,164,126,170,138,174,148,179,159,177,173,171,186,163,192,160,180,146,174,140,182,134,184,124,184,113,186,105,194,114,205,109,213,106,219,101,206,95,203,88,202,79,201,69,193,68,183,74,169,74,162,78,161,86,152,86,139,86,132,86,132,100,119,106,108,107,96,112" data-pic="zwettl" />
<area href="kontakt/horn<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="209,90,221,99,226,106,235,110,237,115,251,118,263,116,276,112,286,106,290,96,276,90,269,85,281,68,275,59,267,55,261,53,258,50,247,42,235,38,238,49,226,54,221,61,223,72,218,72,212,80,206,81" data-pic="horn" />
<area href="kontakt/waidhofen-thaya<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="162,21,181,16,189,13,210,20,225,33,233,40,235,47,228,51,220,58,219,70,210,78,203,72,199,66,184,67,179,71,165,74,157,77,153,67,160,55,159,43,163,35" data-pic="waidhofen_thaya" />
<area href="kontakt/gmuend<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="133,1,157,6,161,29,158,44,156,58,151,67,156,79,151,83,132,84,127,94,128,99,116,103,106,106,96,109,92,113,95,119,93,122,84,121,80,112,81,99,87,82,95,76,100,65,122,69,128,64,125,59" data-pic="gmuend" />

<area href="kontakt/gaenserndorf<% if Locale=en_US %>?locale=en_US<% end_if %>" shape="poly" coords="464,107,430,113,418,150,402,151,421,182,411,191,388,183,382,189,405,233,426,237,442,237,461,230,467,223,476,223,452,179,449,151,470,133" data-pic="gaenserndorf" />


</map>