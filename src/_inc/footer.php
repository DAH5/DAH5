        <footer>
            <div class="container footer-inner">
                <div><a class="footer-brand" href="/">DAH5<span aria-hidden="true">✳</span></a><p>One human. Lots of little ideas.<br>On the web since 2005.</p></div>
                <div class="footer-links"><a href="/about">About David &amp; DAH5</a><a href="/a-z">Have a rummage</a><a href="/about#contact">Say hello</a></div>
                <div class="footer-colophon"><p>Handmade with <a href="<?php echo STATICPHP_URL; ?>" target="_blank">StaticPHP</a>.</p><p>Peek at the source: <a href="<?php echo GITHUB_URL; ?>" target="_blank">GitHub</a> / <a href="<?php echo GITLAB_URL; ?>" target="_blank">GitLab</a><br><a href="/about#platforms">Where this site lives</a></p></div>
            </div>
        </footer>

        --- loop( metadata = "javascripts" ) ---
        <script type="text/javascript" src="--- loop.item ---"></script>
        --- endloop ---
    </body>
</html>
