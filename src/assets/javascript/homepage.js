(() => {
    const clock = document.getElementById('local-time');
    if (clock) {
        const updateClock = () => {
            const now = new Date();
            clock.dateTime = now.toISOString();
            clock.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            clock.hidden = false;
        };
        updateClock();
        setInterval(updateClock, 1000);
    }
    const surprise = document.querySelector('.surprise-link');
    const destinations = ['/games/love-calculator', '/games/bored-game', '/tools/textpad', '/tools/find-urls-in-string', '/about', '/ext/staticphp'];
    if (surprise) {
        const chooseDestination = () => {
            surprise.href = destinations[Math.floor(Math.random() * destinations.length)];
        };
        chooseDestination();
        surprise.addEventListener('click', chooseDestination);
    }
})();
