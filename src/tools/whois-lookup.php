---
page-title: WHOIS lookup
main-nav-item: tools
stylesheets:
- /assets/css/network-tools.--- StaticPHP.BuildID ---.min.css
javascripts:
- /assets/javascript/network-tools.--- StaticPHP.BuildID ---.min.js
layout: src/_inc/layout.php
---

<section class="minisite-header network-heading">
    <div class="container">
        <a class="text-link" href="/tools">Back to the toolbox</a>
        <p class="eyebrow">A little internet detective work</p>
        <h1>WHOIS lookup</h1>
        <p>Explore the registration information a domain’s registry makes available.</p>
    </div>
</section>
<div class="container network-workspace">
    <nav class="network-nav" aria-label="Network tools">
        <a href="/tools/dns-lookup">DNS</a>
        <a href="/tools/rdns-lookup">Reverse DNS</a>
        <a href="/tools/whois-lookup" aria-current="page">WHOIS</a>
    </nav>
    <div class="lookup-layout">
        <section class="lookup-panel" aria-labelledby="lookup-heading">
            <div class="lookup-panel-label"><span aria-hidden="true">⌘</span> The lookup desk</div>
            <h2 id="lookup-heading">Get to know a domain.</h2>
            <p id="msgDisabled">Please enable JavaScript to use this tool.</p>
            <form id="form" data-kind="whois" data-apiurl="<?php echo NETWORKTOOLS_API_URL; ?>">
                <div class="lookup-field">
                    <label for="txtDomain">Domain name</label>
                    <input type="text" id="txtDomain" placeholder="example.com" required autocomplete="off" autocapitalize="none" spellcheck="false" aria-describedby="query-hint" disabled>
                    <p class="field-hint" id="query-hint">Just the domain, without https:// or a page path.</p>
                </div>
                <button class="button" type="submit" id="btnSubmit" disabled>Look up domain</button>
                <p class="field-hint lookup-service">Powered by my <a href="<?php echo NETWORKTOOLS_URL; ?>/whois" target="_blank">Network Tools</a> service.</p>
            </form>
        </section>
        <aside class="lookup-notes">
            <p class="eyebrow">What's going on here?</p>
            <h2>A peek at the registration desk.</h2>
            <p>WHOIS can tell you about a domain’s registrar, registration dates, and name servers. The details available vary by registry.</p>
            <div class="lookup-tip"><strong>Good to know</strong><p>Personal contact details are often redacted. Some registries limit WHOIS access, so not every domain will return a full record.</p></div>
            <p class="field-hint">Your query is sent to the Network Tools service when you run a lookup.</p>
        </aside>
    </div>
    <section class="lookup-results" aria-labelledby="results-heading">
        <div class="results-heading"><h2 id="results-heading">The findings</h2><span class="result-badge" id="result-badge">Ready when you are</span></div>
        <p id="lookup-status" role="status" aria-live="polite">Run a lookup above and the results will appear here.</p>
        <div id="result" aria-busy="false"></div>
    </section>
    <p class="network-signoff">Another little tool from my corner of the web. <a href="/tools">See what else is in the toolbox.</a></p>
</div>
