<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Si Tumbuh</title>
    
    <!-- Theme setup script to prevent flash of wrong theme -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemPrefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
            
            if (savedTheme === 'light' || (!savedTheme && systemPrefersLight)) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="min-h-screen">
    @yield('content')
    
    <script>
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Update icons if they exist on the page
            const iconDark = document.getElementById('theme-icon-dark');
            const iconLight = document.getElementById('theme-icon-light');
            
            if (iconDark && iconLight) {
                if (newTheme === 'light') {
                    iconDark.classList.remove('hidden');
                    iconLight.classList.add('hidden');
                } else {
                    iconLight.classList.remove('hidden');
                    iconDark.classList.add('hidden');
                }
            }
        }
        
        // Initial icon state setup
        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const iconDark = document.getElementById('theme-icon-dark');
            const iconLight = document.getElementById('theme-icon-light');
            
            if (iconDark && iconLight) {
                if (currentTheme === 'light') {
                    iconDark.classList.remove('hidden');
                    iconLight.classList.add('hidden');
                } else {
                    iconLight.classList.remove('hidden');
                    iconDark.classList.add('hidden');
                }
            }
        });
    </script>
</body>
</html>
