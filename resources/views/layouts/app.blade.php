<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Asseta' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.theme')
    @include('partials.pwa')
    @vite('resources/css/app-ui.css')
    @livewireStyles
</head>
<body class="h-full bg-white text-slate-900 antialiased">
    @php
        $pageTitle = $heading ?? ($title ?? 'Asseta');

        $navIcons = [
            'dashboard' => ['M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
            'assets' => ['M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
            'requests' => ['M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            'purchases' => ['M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z'],
            'mutations' => ['M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
            'monitorings' => [
                'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z',
                'M15 12a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            'maintenances' => ['M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z'],
            'disposals' => ['M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0'],
            'taxes' => ['M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z'],
            'categories' => [
                'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z',
                'M6 6h.008v.008H6V6z',
            ],
            'conditions' => ['M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z'],
            'statuses' => ['M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z'],
            'locations' => [
                'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z',
                'M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z',
            ],
            'sublocations' => ['M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z'],
            'taxtypes' => ['M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
            'ob' => ['M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0118 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3l1.5 1.5 3-3.75'],
            'atk' => ['M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m16.5 0l-1.006-3.018A2.25 2.25 0 0017.111 3H6.889a2.25 2.25 0 00-2.133 1.482L3.75 7.5m16.5 0H3.75m6 3h4.5'],
            'users' => ['M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            'shield' => ['M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z'],
            'employee' => ['M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
            'building' => ['M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z'],
            'subbuilding' => ['M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z'],
            'briefcase' => ['M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0'],
            'settings' => ['M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            'mail' => ['M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75'],
            'activity' => ['M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z'],
            'exception' => ['M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z'],
            'book' => ['M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25'],
            'document' => ['M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
            'back' => ['M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3'],
            'scan' => ['M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z', 'M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z'],
            'fuel' => ['M12 2.25c-3.6 4.2-6.75 7.35-6.75 11.25a6.75 6.75 0 0013.5 0c0-3.9-3.15-7.05-6.75-11.25z'],
            'fuel_balance' => ['M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3'],
            'fuel_transaction' => ['M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z', 'M9 12h6m-6 3h6'],
            'fuel_vehicle' => ['M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
            'fuel_setting' => ['M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            'agenda' => ['M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
        ];

        $currentUser = auth()->user();
        $permissionNames = $currentUser?->getAllPermissions()->pluck('name')->all() ?? [];
        $isAdminArea = request()->routeIs('app.admin.*');
        $canAccessAdminPanel = $currentUser?->hasRole('super_admin') ?? false;
        $todayAgendaCount = ! $isAdminArea && $currentUser !== null && in_array('view_any_agenda', $permissionNames, true)
            ? \App\Models\Agenda::query()->visibleTo($currentUser)->pendingToday()->count()
            : 0;

        $navGroups = [
            [
                'label' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Agenda & Kegiatan', 'route' => 'app.agenda.index', 'active' => 'app.agenda.*', 'icon' => 'agenda', 'permission' => 'view_any_agenda', 'badge' => $todayAgendaCount],
                ],
            ],
            [
                'label' => 'Aset',
                'items' => [
                    ['label' => 'Data Aset', 'route' => 'app.assets.index', 'active' => 'app.assets.*', 'icon' => 'assets', 'permission' => 'view_any_asset'],
                    ['label' => 'Permintaan Barang', 'route' => 'app.requests.index', 'active' => 'app.requests.*', 'icon' => 'requests', 'permission' => 'view_any_asset::requests'],
                    ['label' => 'Pembelian Barang', 'route' => 'app.purchases.index', 'active' => 'app.purchases.*', 'icon' => 'purchases', 'permission' => 'view_any_asset::purchase'],
                    ['label' => 'Mutasi', 'route' => 'app.mutations.index', 'active' => 'app.mutations.*', 'icon' => 'mutations', 'permission' => 'view_any_asset::mutation'],
                    ['label' => 'Monitoring', 'route' => 'app.monitorings.index', 'active' => 'app.monitorings.*', 'icon' => 'monitorings', 'permission' => 'view_any_asset::monitoring'],
                    ['label' => 'Pemeliharaan', 'route' => 'app.maintenances.index', 'active' => 'app.maintenances.*', 'icon' => 'maintenances', 'permission' => 'view_any_asset::maintenance'],
                    ['label' => 'Penghapusan', 'route' => 'app.disposals.index', 'active' => 'app.disposals.*', 'icon' => 'disposals', 'permission' => 'view_any_asset::disposal'],
                    ['label' => 'Pajak Aset', 'route' => 'app.taxes.index', 'active' => 'app.taxes.*', 'icon' => 'taxes', 'permission' => 'view_any_asset::tax'],
                ],
            ],
            [
                'label' => 'Kas BBM',
                'items' => [
                    ['label' => 'Saldo & Deposit', 'route' => 'app.fuel.balances.index', 'active' => 'app.fuel.balances.*', 'icon' => 'fuel_balance', 'permission' => 'view_any_fuel::balance'],
                    ['label' => 'Transaksi BBM', 'route' => 'app.fuel.transactions.index', 'active' => 'app.fuel.transactions.*', 'icon' => 'fuel_transaction', 'permission' => 'view_any_fuel::transaction'],
                    ['label' => 'Kendaraan BBM', 'route' => 'app.fuel.vehicles.index', 'active' => 'app.fuel.vehicles.*', 'icon' => 'fuel_vehicle', 'permission' => 'view_any_fuel::vehicle'],
                ],
            ],
            [
                'label' => 'Kas Kecil',
                'items' => [
                    ['label' => 'Pengisian Kas', 'route' => 'app.petty-cash.deposits.index', 'active' => 'app.petty-cash.deposits.*', 'icon' => 'fuel_balance', 'permission' => 'view_any_petty_cash::deposit'],
                    ['label' => 'Pengeluaran Kas', 'route' => 'app.petty-cash.expenses.index', 'active' => 'app.petty-cash.expenses.*', 'icon' => 'fuel_transaction', 'permission' => 'view_any_petty_cash::expense'],
                    ['label' => 'Kategori Kas Kecil', 'route' => 'app.petty-cash.categories', 'active' => 'app.petty-cash.categories', 'icon' => 'categories', 'permission' => 'view_any_petty_cash::category'],
                    ['label' => 'Verifikasi SPJ', 'route' => 'app.petty-cash.spj.index', 'active' => 'app.petty-cash.spj.*', 'icon' => 'shield', 'permission' => 'verify_petty_cash::expense'],
                ],
            ],
            [
                'label' => 'Operasional',
                'items' => [
                    ['label' => 'Laporan Facility Care', 'route' => 'app.ob-reports', 'active' => 'app.ob-reports', 'icon' => 'ob', 'permission' => 'view_any_facility_care'],
                    ['label' => 'Pengaduan Fasilitas', 'route' => 'app.facility-complaints', 'active' => 'app.facility-complaints', 'icon' => 'exception', 'permission' => 'view_any_facility_care'],
                    ['label' => 'Pengelolaan ATK', 'route' => 'app.atk', 'active' => 'app.atk', 'icon' => 'atk', 'permission' => 'view_any_atk'],
                    ['label' => 'Stock ATK', 'route' => 'app.atk.stock', 'active' => 'app.atk.stock', 'icon' => 'atk', 'permission' => 'view_any_atk'],
                ],
            ],
            [
                'label' => 'Master',
                'items' => [
                    ['label' => 'Kategori', 'route' => 'app.master.categories', 'active' => 'app.master.categories', 'icon' => 'categories', 'permission' => 'view_any_master::assets::category'],
                    ['label' => 'Atribut Kategori', 'route' => 'app.master.categories.fields', 'active' => 'app.master.categories.fields', 'icon' => 'categories', 'permission' => 'view_any_master::assets::category'],
                    ['label' => 'Kondisi', 'route' => 'app.master.conditions', 'active' => 'app.master.conditions', 'icon' => 'conditions', 'permission' => 'view_any_master::assets::condition'],
                    ['label' => 'Status', 'route' => 'app.master.statuses', 'active' => 'app.master.statuses', 'icon' => 'statuses', 'permission' => 'view_any_master::assets::status'],
                    ['label' => 'Lokasi', 'route' => 'app.master.locations', 'active' => 'app.master.locations', 'icon' => 'locations', 'permission' => 'view_any_master::assets::location'],
                    ['label' => 'Sub Lokasi', 'route' => 'app.master.sub-locations', 'active' => 'app.master.sub-locations', 'icon' => 'sublocations', 'permission' => 'view_any_master::assets::sub::location'],
                    ['label' => 'Jenis Pajak', 'route' => 'app.master.tax-types', 'active' => 'app.master.tax-types', 'icon' => 'taxtypes', 'permission' => 'view_any_master::tax::type'],
                ],
            ],
            [
                'label' => 'Master BBM',
                'items' => [
                    ['label' => 'Jenis Kendaraan', 'route' => 'app.fuel.master.vehicle-types', 'active' => 'app.fuel.master.vehicle-types', 'icon' => 'fuel_vehicle', 'permission' => 'view_any_fuel::vehicle::type'],
                    ['label' => 'Jenis BBM', 'route' => 'app.fuel.master.fuel-types', 'active' => 'app.fuel.master.fuel-types', 'icon' => 'fuel', 'permission' => 'view_any_fuel::type'],
                    ['label' => 'Produk BBM', 'route' => 'app.fuel.master.fuels', 'active' => 'app.fuel.master.fuels', 'icon' => 'fuel_transaction', 'permission' => 'view_any_fuel'],
                    ['label' => 'Pengaturan Dokumen', 'route' => 'app.fuel.settings', 'active' => 'app.fuel.settings', 'icon' => 'fuel_setting', 'permission' => 'view_any_fuel::company'],
                ],
            ],
        ];

        if ($canAccessAdminPanel) {
            $navGroups[] = [
                'label' => 'Administrasi',
                'items' => [
                    ['label' => 'Panel Admin', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.*', 'icon' => 'shield'],
                ],
            ];
        }

        $adminNavGroups = [
            [
                'label' => 'Ringkasan',
                'items' => [
                    ['label' => 'Dashboard Admin', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.dashboard', 'icon' => 'dashboard'],
                ],
            ],
            [
                'label' => 'Master Pegawai',
                'items' => [
                    ['label' => 'Pegawai', 'route' => 'app.admin.employees.index', 'active' => 'app.admin.employees.*', 'icon' => 'employee', 'permission' => 'view_any_employee'],
                ],
            ],
            [
                'label' => 'Master',
                'items' => [
                    ['label' => 'Bagian', 'route' => 'app.admin.departments.index', 'active' => 'app.admin.departments.*', 'icon' => 'building', 'permission' => 'view_any_master::departments'],
                    ['label' => 'Sub Bagian', 'route' => 'app.admin.sub-departments.index', 'active' => 'app.admin.sub-departments.*', 'icon' => 'subbuilding', 'permission' => 'view_any_master::sub::departments'],
                    ['label' => 'Jabatan', 'route' => 'app.admin.positions.index', 'active' => 'app.admin.positions.*', 'icon' => 'briefcase', 'permission' => 'view_any_master::employee::position'],
                    ['label' => 'Cabang & Unit', 'route' => 'app.admin.cabang-units.index', 'active' => 'app.admin.cabang-units.*', 'icon' => 'building', 'permission' => 'view_any_master::cabang::unit'],
                ],
            ],
            [
                'label' => 'Access',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'app.admin.users.index', 'active' => 'app.admin.users.*', 'icon' => 'users', 'permission' => 'view_any_user'],
                    ['label' => 'Role & Permission', 'route' => 'app.admin.roles.index', 'active' => 'app.admin.roles.*', 'icon' => 'shield', 'permission' => 'view_any_shield::role'],
                ],
            ],
            [
                'label' => 'Settings',
                'items' => [
                    ['label' => 'Pengaturan Umum', 'route' => 'app.admin.settings.general', 'active' => 'app.admin.settings.general', 'icon' => 'settings', 'permission' => 'page_ManageGeneral'],
                    ['label' => 'Pengaturan Mail', 'route' => 'app.admin.settings.mail', 'active' => 'app.admin.settings.mail', 'icon' => 'mail', 'permission' => 'page_ManageMail'],
                ],
            ],
            [
                'label' => 'Activities',
                'items' => [
                    ['label' => 'Log Aktivitas', 'route' => 'app.admin.activity-logs.index', 'active' => 'app.admin.activity-logs.*', 'icon' => 'activity', 'permission' => 'view_any_activity'],
                ],
            ],
            [
                'label' => 'Exceptions',
                'items' => [
                    ['label' => 'Exception', 'route' => 'app.admin.exceptions.index', 'active' => 'app.admin.exceptions.*', 'icon' => 'exception', 'permission' => 'view_any_exception'],
                ],
            ],
            [
                'label' => 'Dokumen Aplikasi',
                'items' => [
                    ['label' => 'Manual Book', 'route' => 'app.manual', 'active' => 'app.manual', 'icon' => 'book'],
                    ['label' => 'Technical Documentation', 'url' => 'https://docs.google.com/document/d/19wMNkz7oW29tYP5DRw1B4ab1ty61PpwxMdwotJeCRK0/edit?usp=sharing', 'external' => true, 'icon' => 'document', 'permission' => 'page_TechnicalDocumentation'],
                ],
            ],
            [
                'label' => 'Aplikasi',
                'items' => [
                    ['label' => 'Kembali ke Aplikasi', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'back'],
                ],
            ],
        ];

        $filterNavGroups = function (array $groups) use ($permissionNames): array {
            foreach ($groups as &$group) {
                $group['items'] = array_values(array_filter(
                    $group['items'],
                    fn (array $item) => empty($item['permission']) || in_array($item['permission'], $permissionNames, true),
                ));
            }

            unset($group);

            return array_values(array_filter($groups, fn (array $group) => $group['items'] !== []));
        };

        $navGroups = $filterNavGroups($navGroups);
        $adminNavGroups = $filterNavGroups($adminNavGroups);
        $navGroups = $isAdminArea ? $adminNavGroups : $navGroups;

        $mobileTabs = $isAdminArea
            ? [
                ['label' => 'Ringkasan', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Pengguna', 'route' => 'app.admin.users.index', 'active' => 'app.admin.users.*', 'icon' => 'users', 'permission' => 'view_any_user'],
                ['label' => 'Role', 'route' => 'app.admin.roles.index', 'active' => 'app.admin.roles.*', 'icon' => 'shield', 'permission' => 'view_any_shield::role'],
                ['label' => 'Pegawai', 'route' => 'app.admin.employees.index', 'active' => 'app.admin.employees.*', 'icon' => 'employee', 'permission' => 'view_any_employee'],
            ]
            : [
                ['label' => 'Dashboard', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Aset', 'route' => 'app.assets.index', 'active' => 'app.assets.*', 'icon' => 'assets', 'permission' => 'view_any_asset'],
                ['label' => 'Permintaan', 'route' => 'app.requests.index', 'active' => 'app.requests.*', 'icon' => 'requests', 'permission' => 'view_any_asset::requests'],
                ['label' => 'Monitoring', 'route' => 'app.monitorings.index', 'active' => 'app.monitorings.*', 'icon' => 'monitorings', 'permission' => 'view_any_asset::monitoring'],
            ];

        $mobileTabs = array_values(array_filter(
            $mobileTabs,
            fn (array $tab) => empty($tab['permission']) || in_array($tab['permission'], $permissionNames, true),
        ));

        $mobileMenuActive = ! collect($mobileTabs)->contains(fn (array $tab) => request()->routeIs($tab['active']));
    @endphp

    <div x-data="{ searchOpen: false, userOpen: false }" class="min-h-full">
        <aside class="app-sidebar fixed inset-y-0 left-0 z-50 hidden w-72 flex-col overflow-hidden bg-gradient-to-b from-blue-950 via-blue-900 to-blue-950 text-white shadow-2xl shadow-blue-950/30 lg:flex">

            <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-64 -translate-x-1/2 rounded-full bg-blue-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-blue-950/80 to-transparent"></div>

            <div class="relative flex h-20 items-center gap-3 border-b border-white/10 px-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-lg font-bold tracking-tight text-blue-900 shadow-lg shadow-blue-950/30 ring-1 ring-white/60">
                    A
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[15px] font-semibold tracking-tight text-white">{{ $isAdminArea ? 'Asseta Admin' : 'Asseta' }}</p>
                    <p class="truncate text-[11px] font-medium uppercase tracking-[0.18em] text-blue-300">{{ $isAdminArea ? 'Administrasi' : 'Manajemen Aset' }}</p>
                </div>
            </div>

            <nav class="sidebar-scroll relative flex-1 space-y-7 overflow-y-auto px-3 py-6" aria-label="Navigasi utama">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="px-3 pb-2.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-blue-300/80">{{ $group['label'] }}</p>
                        <div class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = ! empty($item['active']) && request()->routeIs($item['active']);
                                    $itemUrl = $item['url'] ?? route($item['route']);
                                @endphp
                                <a
                                    href="{{ $itemUrl }}"
                                    @if (empty($item['external'])) wire:navigate.hover @else target="_blank" rel="noopener" @endif
                                    @if ($isActive) aria-current="page" @endif
                                    class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70 {{ $isActive ? 'bg-white/10 text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] ring-1 ring-inset ring-white/15' : 'text-blue-100/90 hover:bg-white/5 hover:text-white' }}"
                                >
                                    @if ($isActive)
                                        <span class="absolute inset-y-2.5 left-0 w-0.5 rounded-full bg-white"></span>
                                    @endif
                                    <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isActive ? 'text-white' : 'text-blue-300 group-hover:text-blue-100' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        @foreach ($navIcons[$item['icon']] ?? [] as $path)
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                                        @endforeach
                                    </svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span aria-label="{{ $item['badge'] }} agenda hari ini" class="ml-auto inline-flex min-w-[1.35rem] shrink-0 items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 pt-[env(safe-area-inset-top)] backdrop-blur supports-[backdrop-filter]:bg-white/75">
                <div class="flex h-16 items-center gap-2 px-4 sm:gap-3 sm:px-6 lg:h-20 lg:px-8">
                    <a href="{{ route('app.dashboard') }}" wire:navigate class="flex shrink-0 items-center gap-2 lg:hidden max-[419px]:hidden" aria-label="Asseta">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-900 text-sm font-bold text-white shadow-sm">A</span>
                    </a>

                    <div class="min-w-0 flex-1">
                        <nav class="hidden items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400 lg:flex" aria-label="Breadcrumb">
                            <span>Asseta</span>
                            <svg class="h-3 w-3 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            <span class="truncate text-slate-500">{{ $isAdminArea ? 'Administrasi' : 'Aplikasi' }}</span>
                        </nav>
                        <div class="flex min-w-0 items-center gap-2">
                            <p class="truncate text-sm font-semibold tracking-tight text-slate-900 sm:text-[15px] lg:mt-0.5">{{ $pageTitle }}</p>
                            @if ($isAdminArea)
                                <span class="hidden shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-blue-700 sm:inline-flex">Admin</span>
                            @endif
                        </div>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-0.5 sm:gap-1">
                        <button
                            type="button"
                            onclick="window.appToggleTheme()"
                            aria-label="Ganti mode gelap atau terang"
                            title="Ganti tema"
                            class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 max-[379px]:hidden"
                        >
                            <svg class="theme-icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                            <svg class="theme-icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                        </button>

                        <div class="relative">
                            <button
                                type="button"
                                @click="searchOpen = !searchOpen; userOpen = false"
                                :aria-expanded="searchOpen.toString()"
                                aria-label="Cari aset"
                                class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                            </button>

                            <div
                                x-cloak
                                x-show="searchOpen"
                                x-transition.origin.top.right
                                x-effect="if (searchOpen) $nextTick(() => $refs.navbarSearch?.focus())"
                                @click.outside="searchOpen = false"
                                class="absolute right-0 z-40 mt-2 w-[min(20rem,calc(100vw_-_2rem))] rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10"
                            >
                                <form action="{{ route('app.assets.index') }}" method="GET">
                                    <label for="navbar-search" class="sr-only">Cari aset</label>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                                        <input
                                            id="navbar-search"
                                            x-ref="navbarSearch"
                                            type="search"
                                            name="q"
                                            value="{{ request()->routeIs('app.assets.index') ? request('q') : '' }}"
                                            placeholder="Cari aset, nomor aset…"
                                            @keydown.escape="searchOpen = false"
                                            class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-500/15"
                                        >
                                    </div>
                                </form>
                            </div>
                        </div>

                        <span class="mx-0.5 hidden h-6 w-px bg-slate-200 sm:block" aria-hidden="true"></span>

                        <div class="relative max-[379px]:hidden" @click.outside="userOpen = false">
                            <button
                                type="button"
                                @click="userOpen = !userOpen; searchOpen = false"
                                :aria-expanded="userOpen.toString()"
                                aria-haspopup="menu"
                                class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            >
                                @php $headerAvatar = auth()->user()?->getFirstMediaUrl('avatars', 'thumb'); @endphp
                                <span class="relative inline-flex shrink-0 items-center justify-center">
                                    <span class="profile-avatar-ring flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-blue-900 text-xs font-semibold text-white shadow-sm ring-2">
                                        @if ($headerAvatar)
                                            <img src="{{ $headerAvatar }}" alt="{{ auth()->user()?->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr(auth()->user()?->firstname ?? 'U', 0, 1)) }}
                                        @endif
                                    </span>
                                    <span class="profile-status-dot absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 bg-emerald-400 shadow-sm" aria-hidden="true"></span>
                                </span>
                                <span class="hidden max-w-[150px] truncate py-0.5 text-sm font-medium capitalize leading-normal text-slate-700 sm:block">{{ auth()->user()?->name }}</span>
                                <svg class="hidden h-4 w-4 shrink-0 text-slate-400 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div
                                x-cloak
                                x-show="userOpen"
                                x-transition.origin.top.right
                                role="menu"
                                class="absolute right-0 z-40 mt-2 w-[min(18rem,calc(100vw_-_2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10"
                            >
                                <div class="border-b border-slate-100 px-4 py-3">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()?->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ auth()->user()?->email }}</p>
                                </div>
                                @if ($canAccessAdminPanel)
                                    <a href="{{ $isAdminArea ? route('app.dashboard') : route('app.admin.dashboard') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
                                        {{ $isAdminArea ? 'Kembali ke Aplikasi' : 'Panel Admin' }}
                                    </a>
                                @endif
                                <a href="{{ route('app.manual') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                    Manual Book
                                </a>
                                <a href="{{ route('app.profile') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    Ubah Profil
                                </a>
                                <form method="POST" action="{{ route('app.logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2 px-4 py-3 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3H9m9 0l-3-3m3 3l-3 3"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="bg-white px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-6">
                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Inline install prompt: pushes content instead of covering cards/actions. --}}
                <div id="pwa-install-banner" class="mb-4 hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3 shadow-sm sm:p-4" role="status" aria-live="polite">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-blue-950 text-sm font-bold text-white">A</span>
                        <div class="min-w-[10rem] flex-1">
                            <p class="text-sm font-semibold text-slate-900">Pasang Asseta</p>
                            <p class="mt-0.5 text-xs text-slate-600">Buka lebih cepat dari layar utama seperti aplikasi.</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <button type="button" id="pwa-install-button" class="rounded-xl bg-blue-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Pasang</button>
                            <button type="button" id="pwa-install-dismiss" class="rounded-lg p-2 text-slate-500 transition hover:bg-white hover:text-slate-700" aria-label="Tutup promosi pasang aplikasi">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{ $slot }}
            </main>
        </div>
    </div>

    <div x-data="{ menuOpen: false }" class="contents">
    {{-- Mobile bottom tabs --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur-lg lg:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Navigasi aplikasi">
        <div class="grid h-16" style="grid-template-columns: repeat({{ count($mobileTabs) + 1 }}, minmax(0, 1fr));">
            @foreach ($mobileTabs as $tab)
                @php $tabActive = request()->routeIs($tab['active']); @endphp
                <a
                    href="{{ route($tab['route']) }}"
                    wire:navigate.hover
                    @if ($tabActive) aria-current="page" @endif
                    class="group flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ $tabActive ? 'text-blue-900' : 'text-slate-500' }}"
                >
                    <span class="flex h-7 w-12 items-center justify-center rounded-xl transition {{ $tabActive ? 'bg-blue-50 text-blue-900' : 'text-slate-400 group-hover:bg-slate-50 group-hover:text-slate-700' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            @foreach ($navIcons[$tab['icon']] ?? [] as $path)
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                            @endforeach
                        </svg>
                    </span>
                    <span class="truncate px-1">{{ $tab['label'] }}</span>
                </a>
            @endforeach

            <button
                type="button"
                @click="menuOpen = true; searchOpen = false; userOpen = false"
                aria-label="Buka semua menu"
                class="group flex flex-col items-center justify-center gap-1 text-[10px] font-medium transition {{ $mobileMenuActive ? 'text-blue-900' : 'text-slate-500' }}"
            >
                <span class="flex h-7 w-12 items-center justify-center rounded-xl transition {{ $mobileMenuActive ? 'bg-blue-50 text-blue-900' : 'text-slate-400 group-hover:bg-slate-50 group-hover:text-slate-700' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                </span>
                <span class="truncate px-1">Menu</span>
            </button>
        </div>
    </nav>

    {{-- All menus sheet --}}
    <div x-cloak x-show="menuOpen" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Semua menu" x-effect="document.body.style.overflow = menuOpen ? 'hidden' : ''">
        <div x-show="menuOpen" x-transition.opacity class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" @click="menuOpen = false"></div>

        <div
            x-show="menuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full"
            class="absolute inset-x-0 bottom-0 flex max-h-[85dvh] flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl"
            style="padding-bottom: env(safe-area-inset-bottom)"
        >
            <div class="mx-auto mt-2 h-1.5 w-10 shrink-0 rounded-full bg-slate-200"></div>

            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <div>
                    <p class="text-base font-semibold text-slate-900">{{ $isAdminArea ? 'Menu Admin' : 'Semua Menu' }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()?->name }}</p>
                </div>
                <button type="button" @click="menuOpen = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-4" aria-label="Semua menu">
                @foreach ($navGroups as $group)
                    <div class="mb-5 last:mb-0">
                        <p class="mb-2 px-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ $group['label'] }}</p>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($group['items'] as $item)
                                @php
                                    $menuItemActive = ! empty($item['active']) && request()->routeIs($item['active']);
                                    $menuItemUrl = $item['url'] ?? route($item['route']);
                                @endphp
                                <a
                                    href="{{ $menuItemUrl }}"
                                    @if (empty($item['external'])) wire:navigate.hover @else target="_blank" rel="noopener" @endif
                                    @click="menuOpen = false"
                                    class="flex items-center gap-2.5 rounded-xl border px-3 py-3 text-left text-[13px] font-medium transition {{ $menuItemActive ? 'border-blue-200 bg-blue-50 text-blue-900' : 'border-slate-100 bg-slate-50/60 text-slate-700 hover:border-slate-200 hover:bg-white' }}"
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $menuItemActive ? 'bg-white text-blue-700' : 'bg-white text-slate-500' }}">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                            @foreach ($navIcons[$item['icon']] ?? [] as $path)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                                            @endforeach
                                        </svg>
                                    </span>
                                    <span class="min-w-0 text-[12px] leading-tight">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span aria-label="{{ $item['badge'] }} agenda hari ini" class="ml-auto shrink-0 rounded-full bg-rose-600 px-1.5 py-0.5 text-[10px] font-semibold leading-none text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="space-y-2 border-t border-slate-100 p-4">
                @if ($canAccessAdminPanel)
                    <a href="{{ $isAdminArea ? route('app.dashboard') : route('app.admin.dashboard') }}" wire:navigate @click="menuOpen = false" class="flex w-full items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
                        {{ $isAdminArea ? 'Kembali ke Aplikasi' : 'Panel Admin' }}
                    </a>
                @endif
                <button type="button" onclick="window.appToggleTheme()" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    <svg class="theme-icon-moon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg class="theme-icon-sun h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                    Ganti Tema
                </button>
                <a href="{{ route('app.manual') }}" wire:navigate @click="menuOpen = false" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                    Manual Book
                </a>
                <a href="{{ route('app.profile') }}" wire:navigate @click="menuOpen = false" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    Ubah Profil
                </a>
                <form method="POST" action="{{ route('app.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3H9m9 0l-3-3m3 3l-3 3"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    </div>

    <script>
        (function () {
            var banner = document.getElementById('pwa-install-banner');
            var deferredPrompt = null;

            if (!banner) return;

            try {
                if (localStorage.getItem('asseta-install-dismissed') === '1') return;
            } catch (e) {}

            if (window.matchMedia('(display-mode: standalone)').matches) return;

            window.addEventListener('beforeinstallprompt', function (event) {
                event.preventDefault();
                deferredPrompt = event;
                banner.classList.remove('hidden');
            });

            document.getElementById('pwa-install-button')?.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                banner.classList.add('hidden');
            });

            document.getElementById('pwa-install-dismiss')?.addEventListener('click', function () {
                banner.classList.add('hidden');
                try { localStorage.setItem('asseta-install-dismissed', '1'); } catch (e) {}
            });

            window.addEventListener('appinstalled', function () {
                banner.classList.add('hidden');
            });
        })();
    </script>

    @include('partials.leaflet-map-scripts')
    @include('partials.searchable-select-script')
    @livewireScripts
</body>
</html>
