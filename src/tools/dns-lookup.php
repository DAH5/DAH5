---
page-title: DNS lookup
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
        <h1>DNS lookup</h1>
        <p>A little peek behind a website. Look up its addresses, mail servers, and other DNS records.</p>
    </div>
</section>
<div class="container network-workspace">
    <nav class="network-nav" aria-label="Network tools">
        <a href="/tools/dns-lookup" aria-current="page">DNS</a>
        <a href="/tools/rdns-lookup">Reverse DNS</a>
        <a href="/tools/whois-lookup">WHOIS</a>
    </nav>
    <div class="lookup-layout">
        <section class="lookup-panel" aria-labelledby="lookup-heading">
            <div class="lookup-panel-label"><span aria-hidden="true">⌘</span> The lookup desk</div>
            <h2 id="lookup-heading">See where a domain points.</h2>
            <p id="msgDisabled">Please enable JavaScript to use this tool.</p>
            <form id="form" data-kind="dns" data-apiurl="<?php echo NETWORKTOOLS_API_URL; ?>">
                <div class="lookup-field">
                    <label for="txtDomain">Domain name</label>
                    <input type="text" id="txtDomain" placeholder="example.com" required autocomplete="off" autocapitalize="none" spellcheck="false" aria-describedby="query-hint" disabled>
                    <p class="field-hint" id="query-hint">Just the domain, without https:// or a page path.</p>
                </div>
                <div class="lookup-field"><label for="listType">Record type</label><select id="listType" disabled>
                    <option value="ALL">All records</option>
                    <option value="A">A · IPv4 address</option>
                    <option value="AAAA">AAAA · IPv6 address</option>
                    <option value="MX">MX · Mail servers</option>
                    <option value="TXT">TXT · Text records</option>
                    <option value="CNAME">CNAME · Alias</option>
                    <option value="NS">NS · Name servers</option>
                    <option value="SOA">SOA · Zone information</option>
                </select></div>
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
                <button class="button" type="submit" id="btnSubmit" disabled>Look up records</button>
                <p class="field-hint lookup-service">Powered by my <a href="<?php echo NETWORKTOOLS_URL; ?>/dns" target="_blank">Network Tools</a> service.</p>
            </form>
        </section>
        <aside class="lookup-notes">
            <p class="eyebrow">What's going on here?</p>
            <h2>DNS is the internet’s address book.</h2>
            <p>A and AAAA records point to IP addresses. MX records handle email. TXT records hold text used for things like domain verification.</p>
            <div class="lookup-tip"><strong>Good to know</strong><p>Choose all records for a general look, or select a specific type. TTL is the number of seconds a record can be cached.</p></div>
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
