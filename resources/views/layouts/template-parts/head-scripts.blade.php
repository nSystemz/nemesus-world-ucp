<!-- Theme style -->
<link rel="stylesheet" href="{{asset('adminlte/dist/css/adminlte.css')}}">
<!-- Fontawesome -->
<link rel="stylesheet" href="{{asset('fontawesome/css/all.min.css')}}">
<!-- Fonts -->
<link rel="stylesheet" href="{{asset('css/fonts.css')}}">
<!-- Nemesus World Branding -->
<link rel="stylesheet" href="{{asset('css/nemesus-world.css')}}?v={{ filemtime(public_path('css/nemesus-world.css')) }}">
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Imgur verweigert Bilder, wenn die Seite von 127.0.0.1 kommt - fremden Servern keine Herkunft mitschicken -->
<meta name="referrer" content="same-origin">
