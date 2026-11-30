---
page-title: Find URLs in String
main-nav-item: tools
stylesheets:
- /assets/css/network-tools.--- StaticPHP.BuildID ---.min.css
- /assets/css/url-finder.--- StaticPHP.BuildID ---.min.css
javascripts:
- /assets/javascript/tool-find-urls-in-string.--- StaticPHP.BuildID ---.js
layout: src/_inc/layout.php
---
<section class="minisite-header network-heading">
    <div class="container">
        <a class="text-link" href="/tools">Back to the toolbox</a>
        <p class="eyebrow">Less hunting. More finding.</p>
        <h1>Find URLs in String</h1>
        <p>A pile of text, a handful of links. Let's pick out the useful bits.</p>
    </div>
</section>
<div class="container network-workspace url-workspace">
    <div class="lookup-layout">
        <section class="lookup-panel" aria-labelledby="finder-heading">
            <div class="lookup-panel-label"><span aria-hidden="true">⌁</span> The link sorter</div>
            <h2 id="finder-heading">Drop your text here.</h2>
            <p id="finder-no-js">Please enable JavaScript to use this tool.</p>
            <form id="url-finder-form">
                <div class="lookup-field">
                    <label for="txtFindUrlsInString">Text to search</label>
                    <textarea id="txtFindUrlsInString" rows="8" placeholder="Paste an email, a note, or a bit of HTML…" aria-describedby="finder-hint" spellcheck="false" disabled></textarea>
                    <p class="field-hint" id="finder-hint">Looks for links beginning with http:// or https://.</p>
                </div>
                <div class="finder-options">
                    <label><input type="checkbox" id="excludeTrailingBracketFindUrlsInString" disabled> Remove unmatched closing brackets</label>
                    <p class="field-hint">Handy for links in parentheses. Balanced brackets inside a URL are kept.</p>
                    <label><input type="checkbox" id="unique-urls" disabled> Show each exact URL only once</label>
                </div>
                <div class="finder-actions">
                    <button class="button" type="submit" id="btnFindUrlsInString" disabled>Find the links</button>
                    <button class="finder-secondary" type="button" id="finder-example" disabled>Try an example</button>
                    <button class="finder-secondary" type="button" id="finder-clear" disabled>Clear</button>
                </div>
            </form>
        </section>
        <aside class="lookup-notes">
            <p class="eyebrow">A little less copy-and-paste</p>
            <h2>Find the links.<br>Skip the rummaging.</h2>
            <p>Pull web addresses out of notes, messages, or source code. Keep them in order, remove repeats if you like, then copy the whole collection.</p>
            <div class="lookup-tip"><strong>Your text stays here.</strong><p>This tool runs in your browser. Your text isn't uploaded, saved, or sent to a lookup service.</p></div>
            <p class="field-hint">Links are extracted, not visited or checked for availability. Opening a result takes you to that website in a new tab.</p>
        </aside>
    </div>
    <section class="lookup-results" aria-labelledby="results-heading">
        <div class="results-heading"><h2 id="results-heading">The links you were looking for</h2><span class="result-badge" id="finder-count">Ready when you are</span></div>
        <p id="finder-status" role="status" aria-live="polite">Add some text above to start your collection.</p>
        <div id="resultFindUrlsInString"></div>
        <div id="finder-copy-area" hidden>
            <button class="finder-secondary" type="button" id="finder-copy">Copy all links</button>
            <div id="finder-copy-fallback" hidden><label for="finder-copy-text">Select and copy these links:</label><textarea id="finder-copy-text" readonly rows="5"></textarea></div>
        </div>
    </section>
    <p class="network-signoff">Another little tool from my corner of the web. <a href="/tools">See what else is in the toolbox.</a></p>
</div>
