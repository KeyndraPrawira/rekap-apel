<div id="loading-screen" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white" style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; background: #fff;">
    <img src="{{ asset('profile/logo-sipaten.png') }}" alt="SIPATEN" class="h-full w-full object-contain" style="width: 300px; height: 100vh; object-fit: contain;" fetchpriority="high">
</div>

<script>
    (() => {
        const loadingScreen = document.getElementById('loading-screen');
        const hideLoadingScreen = () => loadingScreen.style.display = 'none';

        if (document.readyState === 'complete') {
            hideLoadingScreen();
        } else {
            window.addEventListener('load', hideLoadingScreen, { once: true });
        }
    })();
</script>
