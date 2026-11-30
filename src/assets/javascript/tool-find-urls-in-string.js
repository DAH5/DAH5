// Keep extraction separate from the page so it can be reused and checked easily.
function extractUrls(text, excludeTrailingBracket = false) {
    const candidates = text.match(/\bhttps?:\/\/[^\s<>"'`]+/gi) || [];
    const urls = [];
    for (let candidate of candidates) {
        if (excludeTrailingBracket) {
            const pairs = { ')': '(', ']': '[', '}': '{' };
            while (pairs[candidate.slice(-1)]) {
                const close = candidate.slice(-1);
                const open = pairs[close];
                const count = character => candidate.split(character).length - 1;
                if (count(close) <= count(open)) break;
                candidate = candidate.slice(0, -1);
            }
        }
        try {
            const parsed = new URL(candidate);
            if (parsed.protocol === 'http:' || parsed.protocol === 'https:') urls.push(candidate);
        } catch { /* Ignore incomplete addresses such as https://. */ }
    }
    return urls;
}

(() => {
    const form = document.getElementById('url-finder-form');
    const input = document.getElementById('txtFindUrlsInString');
    const brackets = document.getElementById('excludeTrailingBracketFindUrlsInString');
    const unique = document.getElementById('unique-urls');
    const result = document.getElementById('resultFindUrlsInString');
    const status = document.getElementById('finder-status');
    const count = document.getElementById('finder-count');
    const copyArea = document.getElementById('finder-copy-area');
    const fallback = document.getElementById('finder-copy-fallback');
    const copyText = document.getElementById('finder-copy-text');
    const copyButton = document.getElementById('finder-copy');
    let links = [];
    let revision = 0;
    document.getElementById('finder-no-js').hidden = true;
    form.querySelectorAll('[disabled]').forEach(control => { control.disabled = false; });

    function resetResults(message) {
        revision++;
        links = [];
        result.replaceChildren();
        count.textContent = 'Ready when you are';
        status.textContent = message;
        copyArea.hidden = true;
        fallback.hidden = true;
        copyText.value = '';
        copyButton.disabled = false;
    }
    function findLinks() {
        resetResults('');
        if (!input.value.trim()) {
            status.textContent = 'Paste some text first, or try the example.';
            input.focus();
            return;
        }
        const extracted = extractUrls(input.value, brackets.checked);
        links = unique.checked ? [...new Set(extracted)] : extracted;
        count.textContent = links.length + (links.length === 1 ? ' link found' : ' links found');
        status.textContent = links.length ? 'Found in text order. Open a link in a new tab, or copy the collection below.' : 'No web links found. Look for addresses starting with http:// or https://.';
        if (!links.length) return;
        const list = document.createElement('ul');
        list.className = 'finder-links';
        for (const url of links) {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = url;
            link.textContent = url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            item.append(link);
            list.append(item);
        }
        result.append(list);
        copyArea.hidden = false;
    }
    form.addEventListener('submit', event => { event.preventDefault(); findLinks(); });
    input.addEventListener('input', () => resetResults('Text changed. Find the links to refresh your collection.'));
    [brackets, unique].forEach(control => control.addEventListener('change', () => resetResults('Options changed. Find the links to refresh your collection.')));
    document.getElementById('finder-example').addEventListener('click', () => {
        input.value = 'A few places to explore:\nDAH5: https://dah5.me.uk\nThe toolbox: https://dah5.me.uk/tools\nAn HTML link: <a href="https://example.com">Example</a>\nBack home again: https://dah5.me.uk';
        findLinks();
    });
    document.getElementById('finder-clear').addEventListener('click', () => {
        input.value = '';
        resetResults('All clear. Ready for another bit of text.');
        input.focus();
    });
    copyButton.addEventListener('click', async () => {
        const currentRevision = revision;
        const text = links.join('\n');
        copyButton.disabled = true;
        try {
            await navigator.clipboard.writeText(text);
            if (currentRevision === revision) status.textContent = 'Copied! Your links are ready to paste.';
        } catch {
            if (currentRevision !== revision) return;
            fallback.hidden = false;
            copyText.value = text;
            copyText.focus();
            copyText.select();
            status.textContent = 'Automatic copying is unavailable. Copy the selected links below.';
        } finally {
            if (currentRevision === revision) copyButton.disabled = false;
        }
    });
})();
