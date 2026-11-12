<% if $TerminOrt!='' %>
    <div class="row pb-3 pb-lg-5">
        <div class="col-12">
            <div class="bg-warning headerTopLine"></div>
            <div class="h5 fw-bolder text-uppercase"></div>
        </div>
        <div class="col-12 fw-normal lh-1- text-primary">
            <% if TerminOrtName %>
                <div class="pb-3">$TerminOrtName</div>
            <% end_if %>

            $TerminPLZ $TerminOrt
            <br />
            $TerminStrasse
            <br /><br />
            <div class="$CustomClass">
                <% if TerminStrasse %>
                    <iframe class="widgetMapIframe gida-dummy gida-dummy-maps" width="270" height="200" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" data-src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=de&amp;geocode=&amp;q=$TerminStrasse,$TerminOrt&amp;aq=0&amp;oq=$TerminStrasse&amp;ie=UTF8&amp;hq=&amp;hnear=$TerminStrasse,$TerminOrt&amp;t=m&amp;z=11&amp;output=embed&amp;&amp;iwloc="></iframe>
                <% end_if %>
            </div>
        </div>
    </div>
<% end_if %>