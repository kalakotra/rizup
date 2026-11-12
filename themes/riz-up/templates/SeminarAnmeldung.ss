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

	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2.0">
	<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2.0">
	<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2.0">
	<link rel="manifest" href="/site.webmanifest?v=2.0">
	<link rel="mask-icon" href="/safari-pinned-tab.svg?v=2.0" color="#005a9a">
	<link rel="shortcut icon" href="/favicon.ico?v=2.0">
	<meta name="msapplication-TileColor" content="#005a9a">
	<meta name="theme-color" content="#005a9a">

	<meta property="og:image" content="/og-image.jpg">
	<meta property="og:image:height" content="520">
	<meta property="og:image:width" content="993">
	<meta property="og:url" content="http://example.com">
	<meta property="og:title" content="riz up Nieder&ouml;sterreichs Gr&uuml;nderagentur GmbH">
	<meta property="og:description" content="riz up bietet Business Know-How und ist Ansprechpartner f&uuml;r ALLE Gr&uuml;nderInnen und JungunternehmerInnen in ganz Nieder&ouml;sterreich.">

</head>
<body class="$ClassName.ShortName" <% if $i18nScriptDirection %>dir="$i18nScriptDirection"<% end_if %> data-i="$Top.ID">
<% include Header %>
<% if SeminarAnmeldung %>
    <% with SeminarAnmeldung %>
        <div class="container py-3 py-lg-5 ">
			<div
			data-form-id='<% if DynamicsEventFormID %>$DynamicsEventFormID<% else %>432e0451-b7fa-4f34-bdbe-bd16d6a34eab<% end_if %>'
			data-form-api-url='https://public-eur.mkt.dynamics.com/api/v1.0/orgs/1a64e947-1137-f011-9a42-000d3a248d49/eventmanagement'
			data-cached-form-url='https://assets1-eur.mkt.dynamics.com/1a64e947-1137-f011-9a42-000d3a248d49/digitalassets/forms/<% if DynamicsEventFormID %>$DynamicsEventFormID<% else %>432e0451-b7fa-4f34-bdbe-bd16d6a34eab<% end_if %>' data-readable-event-id='$DynamicsReadableID'></div>
			<script src = 'https://cxppusa1formui01cdnsa01-endpoint.azureedge.net/eur/FormLoader/FormLoader.bundle.js' ></script>
		</div>
    <% end_with %>
<% end_if %>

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