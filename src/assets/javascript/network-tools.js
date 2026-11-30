(() => {
    'use strict';
    const form = document.getElementById('form');
    const kind = form.dataset.kind;
    const query = document.getElementById(kind === 'rdns' ? 'txtIP' : 'txtDomain');
    const servers = document.getElementById('listNS');
    const custom = document.getElementById('txtNS');
    const type = document.getElementById('listType');
    const submit = document.getElementById('btnSubmit');
    const result = document.getElementById('result');
    const status = document.getElementById('lookup-status');
    const badge = document.getElementById('result-badge');
    const panel = document.querySelector('.lookup-results');
    const buttonLabel = submit.textContent;
    document.getElementById('msgDisabled').hidden = true;
    query.disabled = false;
    submit.disabled = false;
    if (type) type.disabled = false;
    if (servers) {
        servers.disabled = false;
        const toggleCustom = () => {
            const enabled = servers.value === 'custom';
            document.getElementById('pNS').hidden = !enabled;
            custom.disabled = !enabled;
            custom.required = enabled;
        };
        servers.addEventListener('change', toggleCustom);
        toggleCustom();
    }
    function element(tag, text) {
        const node = document.createElement(tag);
        if (text !== undefined) node.textContent = String(text ?? '—');
        return node;
    }
    function setState(state, message) {
        panel.dataset.state = state;
        status.textContent = message;
        badge.textContent = { loading: 'Looking it up…', success: 'Lookup complete', error: 'Try again', empty: 'No records found' }[state];
        result.setAttribute('aria-busy', state === 'loading' ? 'true' : 'false');
    }
    const fields = {
        SOA: [['mname', 'Primary NS'], ['rname', 'Email'], ['serial', 'Serial'], ['refresh', 'Refresh'], ['retry', 'Retry'], ['expire', 'Expire'], ['minimum', 'Minimum TTL']],
        NS: [['nsdname', 'Name server']], A: [['address', 'IPv4']], AAAA: [['address', 'IPv6']],
        CNAME: [['cname', 'Hostname']], MX: [['preference', 'Priority'], ['exchange', 'Exchange']],
        TXT: [['text', 'Text']], PTR: [['ptrdname', 'Hostname']]
    };
    function renderRecords(answers, value) {
        let count = 0;
        if (!answers || typeof answers !== 'object') throw new Error('The service returned an unexpected response. Please try again.');
        for (const [recordType, group] of Object.entries(answers)) {
            const section = element('section');
            section.className = 'record-group';
            section.append(element('h3', recordType + ' records'));
            const records = group && group.answer && typeof group.answer === 'object' ? Object.values(group.answer) : [];
            if (records.length) {
                const columns = [[kind === 'rdns' ? '_ip' : 'name', kind === 'rdns' ? 'IP address' : 'Name'], ['type', 'Type'], ['class', 'Class'], ['ttl', 'TTL'], ...(fields[recordType] || [])];
                const wrapper = element('div');
                wrapper.className = 'record-table-wrap';
                wrapper.tabIndex = 0;
                wrapper.setAttribute('role', 'region');
                wrapper.setAttribute('aria-label', recordType + ' records, scroll horizontally for more columns');
                const table = element('table');
                const head = element('thead');
                const heading = element('tr');
                columns.forEach(([, title]) => { const th = element('th', title); th.scope = 'col'; heading.append(th); });
                head.append(heading);
                table.append(head);
                const body = element('tbody');
                for (const record of records) {
                    const row = element('tr');
                    columns.forEach(([key]) => row.append(element('td', key === '_ip' ? value : record[key])));
                    body.append(row);
                    count++;
                }
                table.append(body);
                wrapper.append(table);
                section.append(wrapper);
            } else {
                section.append(element('p', 'No ' + recordType + ' records were returned for ' + value + '.'));
            }
            if (group && group.answer_from) {
                const source = element('p', 'Answer from: ' + group.answer_from);
                source.className = 'field-hint';
                section.append(source);
            }
            result.append(section);
        }
        return count;
    }
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (submit.disabled) return;
        const value = query.value.trim();
        query.value = value;
        if (!value || (kind !== 'rdns' && /[\s/:?#]/.test(value))) {
            result.replaceChildren();
            setState('error', kind === 'rdns' ? 'Enter an IP address to get started.' : 'Enter just a domain name, such as example.com, without a URL or page path.');
            query.focus();
            return;
        }
        let ns = servers ? servers.value : '';
        if (ns === 'custom') {
            ns = custom.value.trim().split(/\s+/).filter(Boolean).join('+');
            if (!ns) {
                setState('error', 'Enter at least one custom name server IP address.');
                custom.focus();
                return;
            }
        }
        const parts = [value];
        if (type) parts.push(type.value);
        if (servers) parts.push(ns);
        const url = form.dataset.apiurl + '/api/' + kind + '/' + parts.map(part => encodeURIComponent(part).replace(/%2B/g, '+').replace(/%3A/g, ':')).join('/');
        result.replaceChildren();
        setState('loading', 'Asking the network about ' + value + '…');
        submit.disabled = true;
        submit.textContent = 'Looking it up…';
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 20000);
        try {
            const response = await fetch(url, { signal: controller.signal });
            if (!response.ok) throw new Error('The lookup service is unavailable right now. Please try again in a moment.');
            let data;
            try { data = await response.json(); }
            catch { throw new Error('The service returned an unreadable response. Please try again.'); }
            if (data.type !== 'success') throw new Error(typeof data.message === 'string' ? data.message : 'The lookup could not be completed. Check your query and try again.');
            if (kind === 'whois') {
                const registration = data.result || {};
                const text = registration.registrar_response || registration.registry_response;
                if (typeof text !== 'string') throw new Error('No readable registration information was returned. Try another domain.');
                if (text.trim()) result.append(element('pre', text));
                setState(text.trim() ? 'success' : 'empty', text.trim() ? 'Registration information for ' + value + '.' : 'No registration information was returned for ' + value + '.');
            } else {
                const count = renderRecords(data.answers, value);
                setState(count ? 'success' : 'empty', count ? count + ' record' + (count === 1 ? '' : 's') + ' returned for ' + value + '.' : 'No matching records were returned for ' + value + '.');
            }
        } catch (error) {
            result.replaceChildren();
            setState('error', error.name === 'AbortError' ? 'That lookup took too long. Please try again.' : error instanceof TypeError ? 'Could not reach the lookup service. Check your connection and try again.' : error.message);
        } finally {
            clearTimeout(timeout);
            submit.disabled = false;
            submit.textContent = buttonLabel;
        }
    });
})();
