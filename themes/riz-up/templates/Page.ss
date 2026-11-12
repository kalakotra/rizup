<!DOCTYPE html>
<!--
>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
Silverstripe Theme Starter by www.kalakotra.com
>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
-->

<html lang="$ContentLocale">
<head>
	<% base_tag %>
	<title><% if $MetaTitle %>$MetaTitle<% else %>$Title<% end_if %> &raquo; $SiteConfig.Title</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=1">
	$MetaTags(false)

	<link rel="icon" type="image/png" href="/favicon-96x96.png?v=20260511" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=20260511" />
	<link rel="shortcut icon" href="/favicon.ico?v=20260511" />
	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=20260511" />
	<meta name="apple-mobile-web-app-title" content="RIZ-UP" />
	<link rel="manifest" href="/site.webmanifest?v=20260511" />

	<meta property="og:image" content="/og-image.jpg">
	<meta property="og:image:height" content="520">
	<meta property="og:image:width" content="993">
	<meta property="og:url" content="http://example.com">
	<meta property="og:title" content="riz up Nieder&ouml;sterreichs Gr&uuml;nderagentur GmbH">
	<meta property="og:description" content="riz up bietet Business Know-How und ist Ansprechpartner f&uuml;r ALLE Gr&uuml;nderInnen und JungunternehmerInnen in ganz Nieder&ouml;sterreich.">

</head>
<body class="$ClassName.ShortName" <% if $i18nScriptDirection %>dir="$i18nScriptDirection"<% end_if %> data-i="$Top.ID">
	<% with $SiteConfig %>
		<% if $ShowPopup %>
			<% if PopupEndDate.InPast %><% else %>
				<div class="modal" tabindex="-1" id="pagePopupWindow">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-body">
								<% if PopupImage %>
									$PopupImage
								<% end_if %>
								<% if PopupContent %>
									$PopupContent
								<% end_if %>
							</div>
							<div class="modal-footer justify-content-center">
								<% if PopupImageLink %>
									<a href="$PopupImageLink" target="_blank" type="button" class="btn btn-primary">Jetzt einreichen!</a>
								<% end_if %>
								<button type="button" class="btn btn-secondary modalClose" data-bs-dismiss="modal">Nicht anzeigen</button>
							</div>
						</div>
					</div>
				</div>
			<% end_if %>
		<% end_if %>
	<% end_with %>
<% include Header %>
<% include PageHeader %>
$Layout
<% include BigBanner %>
<% include NewsletterForm %>
<% include Footer %>

<script src="https://app.jurafox.de/bot/ccLoader/af55d131f6c4574385657fe101bed048/8d9449f0706fa6418585ece8ac87ef74"></script>

<script>
	setTimeout(function() {
		if (typeof jfCC_stat_ga !== 'undefined' || typeof jfCC_stat_fb !== 'undefined' || typeof jfCC_stat_li !== 'undefined') {
			if (typeof jfCC_stat_ga !== 'undefined') {
				juraFox_GA = 1;
			} else {
				juraFox_GA = 0;
			}
			if (typeof jfCC_stat_fb !== 'undefined') {
				juraFox_FB = 1;
			} else {
				juraFox_FB = 0;
			}
			if (typeof jfCC_stat_li !== 'undefined') {
				juraFox_LI = 1;
			} else {
				juraFox_LI = 0;
			}
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push({ 
			   'juraFox_GA': juraFox_GA,
			  'juraFox_FB': juraFox_FB,
			  'juraFox_LI': juraFox_LI
			});

			//console.log(window.dataLayer);

			(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
			new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
			j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
			'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
			})(window,document,'script','dataLayer','GTM-M4H55J7');
		}
	}, 1000);
</script>

</body>
</html>