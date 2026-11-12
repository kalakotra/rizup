<main>
    <div class="container py-3 py-lg-5">
        <div class="row justify-content-between">
            <div class="col-12 text-center pb-3 pb-lg-5">
                <h1>$Title</h1>
            </div>
            <div class="col-12 ">
                <article>
                    <div class="content">
                        <% if $Query %>
                            <p >Sie haben gesucht <strong>&quot;{$Query}&quot;</strong></p>
                        <% end_if %>
                    </div>
                </article>
            </div>
            <div class="col-12">
                <% if $Results %>
                    <ul id="SearchResults">
                        <% loop $Results %>
                        <li class="py-3">
                            <div>
                                <a href="$Link" class="fs-5">
                                    <% if $MenuTitle %>
                                        $MenuTitle
                                    <% else %>
                                        $Title
                                    <% end_if %>
                                </a>
                            </div>
                            <% if $Content %>
                                <p class="mb-0">$Content.LimitWordCount(10)</p>
                            <% end_if %>
                            <a class="readMoreLink" href="$Link" title="Lesen Sie mehr über &quot;{$Title}&quot;">Lesen Sie mehr über &quot;{$Title}&quot;...</a>
                        </li>
                        <% end_loop %>
                    </ul>
                <% else %>
                    <p>Leider hat Ihre Suchanfrage keine Ergebnisse geliefert.</p>
                <% end_if %>
            </div>
        </div>
    </div>
</main>
