<!DOCTYPE html>
<html lang="en" dir="ltr" class="ps-html">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title inertia>Hubdar Ali | Senior PHP Laravel Developer & Full-Stack Engineer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/devicon.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/devicon.min.css" />
    <script>
        (function () {
            try {
                document.documentElement.classList.remove('dark');
            } catch (e) { }
        })();
    </script>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">

    @routes
    @vite(['resources/js/public.js', "resources/js/Pages/{$page['component']}.vue"])
    @inertiaHead
</head>

<body class="ps-body">
    @inertia
</body>

</html>