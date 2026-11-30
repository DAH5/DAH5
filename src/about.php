---
page-title: About
main-nav-item: about
layout: src/_inc/layout.php
stylesheets:
- /assets/css/about.--- StaticPHP.BuildID ---.min.css
javascripts: /assets/javascript/anti-email-harvesting.--- StaticPHP.BuildID ---.min.js
---
<section class="container about-welcome">
    <div>
        <p class="eyebrow">The human behind DAH5</p>
        <h1>Hello, I'm David.<br><span>Glad you found me.</span></h1>
        <p class="about-lead">I'm a self-taught web developer from Ayrshire, Scotland. This is my little home on the web, and has been since 2005.</p>
        <p>DAH5 is where I share things I've made along the way: games, useful tools, and experiments that have taught me something. Some are practical. Some are just for fun.</p>
        <a class="text-link" href="<?php echo DH_URL; ?>" target="_blank">You can find me on my personal website, too.</a>
    </div>
    <figure class="about-portrait">
        <div class="portrait-paper"><img src="/assets/images/avatars/davidhunter_illustration_transparent_1.--- StaticPHP.BuildID ---.png" alt="Illustration of David Hunter" width="500" height="500"></div>
        <figcaption>David Hunter <span>Ayrshire, Scotland</span></figcaption>
        <span class="portrait-stamp" aria-hidden="true">Hello from<br>Scotland ✳</span>
    </figure>
</section>
<div class="container about-story-layout">
    <aside class="story-margin" aria-label="A little site history">
        <span class="story-flower" aria-hidden="true">✳</span>
        <p class="eyebrow">One domain.<br>Lots of tinkering.</p>
        <p>On the web since<br><strong>2005</strong></p>
        <a href="/">dah5.me.uk</a>
    </aside>
    <section class="about-story" aria-labelledby="story-heading">
        <p class="eyebrow">How it all started</p>
        <h2 id="story-heading">The family computer.<br>A very big rabbit hole.</h2>
        <p>Back in the early 2000s, I found Microsoft FrontPage on the family computer. I started making simple pages and trying out bits of code copied from other websites.</p>
        <p>Then I found somewhere to host those pages for free. Something I'd made on our computer was now on the internet. That was enough to get me hooked.</p>
        <h3>A little place of my own.</h3>
        <p>In 2005, I signed up for web hosting and registered my first domain: <a href="/">dah5.me.uk</a>. It's the same address you're visiting today.</p>
        <p>I learned by making things, getting things wrong, and trying again. This site grew along with me.</p>
        <h3>Still making. Still learning.</h3>
        <p>More than two decades later, there's still plenty to figure out. DAH5 gives me a place to try an idea and share what comes of it, whether that's a <a href="/games">silly game</a>, a <a href="/tools">handy little tool</a>, or the software that builds the site itself.</p>
        <p>I hope you find something here that makes your day a little easier, or gives you a few minutes of fun.</p>
        <p class="story-signature">Thanks for stopping by.<br><strong>David</strong></p>
    </section>
</div>
<section class="container about-hello" id="contact" aria-labelledby="contact-heading">
    <div><p class="eyebrow">There's a person at the other end</p><h2 id="contact-heading">Say hello.</h2><p>Found something useful? Spotted something broken? Or just fancy saying hi? I'd be happy to hear from you.</p></div>
    <div class="hello-address"><span class="email-address">david [dot] hunter [at] <?php echo str_replace( '.', ' [dot] ', DOMAIN ); ?></span></div>
</section>
<section class="container about-bonnet" id="platforms" aria-labelledby="bonnet-heading">
    <div><p class="eyebrow">For the curious</p><h2 id="bonnet-heading">Under the bonnet</h2></div>
    <div class="bonnet-content">
        <p>I built this site with <a href="<?php echo STATICPHP_URL; ?>">StaticPHP</a>, my own static site generator. Making the tools is part of the fun.</p>
        <p>If you'd like a look around the code, it's on <a href="<?php echo GITHUB_URL; ?>">GitHub</a> and <a href="<?php echo GITLAB_URL; ?>">GitLab</a>.</p>
        <p class="hosting-label">The site lives on a few hosting platforms. You can visit each copy here:</p>
        <ul class="hosting-links">
            <li><a href="/ext/deployment/cloudflarepages" rel="nofollow" target="_blank">Cloudflare Pages</a></li>
            <li><a href="/ext/deployment/krystalobjectstorage" rel="nofollow" target="_blank">Krystal Object Storage</a></li>
            <li><a href="/ext/deployment/20i" rel="nofollow" target="_blank">20i</a></li>
            <li><a href="/ext/deployment/neocities" rel="nofollow" target="_blank">Neocities</a></li>
        </ul>
    </div>
</section>
