<nav class="metaNavi">
	<ul class="nav justify-content-end animated">
		<li>
			<a href="https://www.facebook.com/rizupNiederoesterreich" target="_blank" rel="noopener"><i class="fab fa-facebook-square"></i><span class="visually-hidden">Facebook</span></a>
		</li>
		<li>
			<a href="https://www.linkedin.com/company/riz-up/?originalSubdomain=at" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i><span class="visually-hidden">LinkedIN</span></a>
		</li>
		<li>
			<a href="https://www.youtube.com/@RIZUPgr%C3%BCnderagentur" target="_blank" rel="noopener"><i class="fab fa-youtube"></i><span class="visually-hidden">YoutTube</span></a>
		</li>
		<% loop getMyClass.filter("ShowInMeta", "1") %>
			<li class="$LinkingMode nav-item-">
				<a href="$Link" title="$Title.XML" class="nav-link- fw-normal">$MenuTitle.XML</a>
			</li>
		<% end_loop %>
		<li>
			<button type="button" class="btn btn-link fw-normal" data-bs-toggle="modal" data-bs-target="#searchFormModal">
				<i class="fal fa-search"></i> SUCHE
			</button>
		</li>
	</ul>
</nav>