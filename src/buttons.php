---
layout: src/_inc/layout.php
page_title: Buttons
---

<div class="full-height-content" style="max-width: 80rem; margin-left: auto; margin-right: auto; padding: 1rem; background-color: white;">
	<h2>--- metadata.page_title ---</h2>
	<p>Here is a selection of buttons I like. This page is a test of new capability in StaticPHP that lets me loop through files other than web files. In this case, image files, and more specifically GIF files.</p>

	<div style="display: flex; flex-direction: row; flex-wrap: wrap; gap: 1rem;">
		--- loop( dir = "src/assets/images/gifs/buttons-page", file-extensions = ".gif" ) ---
		<img src="--- loop.uri ---">
		--- endloop ---
	</div>
</div>
