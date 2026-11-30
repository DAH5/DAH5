---
page-title: Reverse DNS lookup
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
        <h1>Reverse DNS lookup</h1>
        <p>Got an IP address? See whether it has a hostname attached to it.</p>
    </div>
</section>
<div class="container network-workspace">
    <nav class="network-nav" aria-label="Network tools">
        <a href="/tools/dns-lookup">DNS</a>
        <a href="/tools/rdns-lookup" aria-current="page">Reverse DNS</a>
        <a href="/tools/whois-lookup">WHOIS</a>
    </nav>
    <div class="lookup-layout">
        <section class="lookup-panel" aria-labelledby="lookup-heading">
            <div class="lookup-panel-label"><span aria-hidden="true">⌘</span> The lookup desk</div>
            <h2 id="lookup-heading">Put a name to an IP address.</h2>
            <p id="msgDisabled">Please enable JavaScript to use this tool.</p>
            <form id="form" data-kind="rdns" data-apiurl="<?php echo NETWORKTOOLS_API_URL; ?>">
                <div class="lookup-field">
                    <label for="txtIP">IP address</label>
                    <input type="text" id="txtIP" placeholder="1.1.1.1" required autocomplete="off" autocapitalize="none" spellcheck="false" aria-describedby="query-hint" disabled>
                    <p class="field-hint" id="query-hint">Enter an IPv4 or IPv6 address.</p>
                </div>
                <div class="lookup-field"><label for="listNS">Ask these name servers</label>
                    <select id="listNS" disabled>
                        <option value="1.1.1.1+1.0.0.1">Cloudflare DNS</option>
                        <option value="8.8.8.8+8.8.4.4">Google DNS</option>
                        <option value="1.1.1.1+8.8.8.8">Cloudflare &amp; Google DNS</option>
                        <option value="custom">Custom name servers</option>
                    </select>
                </div>
                <div class="lookup-field" id="pNS" hidden><label for="txtNS">Custom name server IPs</label>
                    <input type="text" id="txtNS" placeholder="1.1.1.1 8.8.8.8" aria-describedby="ns-hint" autocomplete="off" spellcheck="false" disabled>
                    <p class="field-hint" id="ns-hint">Separate IP addresses with spaces.</p>
                </div>
                <button class="button" type="submit" id="btnSubmit" disabled>Find hostname</button>
                <p class="field-hint lookup-service">Powered by my <a href="<?php echo NETWORKTOOLS_URL; ?>/rdns" target="_blank">Network Tools</a> service.</p>
            </form>
        </section>
        <aside class="lookup-notes">
            <p class="eyebrow">What's going on here?</p>
            <h2>The address book, in reverse.</h2>
            <p>A reverse lookup asks for a PTR record: the hostname associated with an IPv4 or IPv6 address.</p>
            <div class="lookup-tip"><strong>Good to know</strong><p>Not every IP address has a PTR record. An empty answer can be perfectly normal, and a hostname may differ from the website you expected.</p></div>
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
