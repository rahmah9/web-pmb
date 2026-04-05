<!DOCTYPE html>
<html>
<head>
    <title>PMB - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

</head>


<body>

    {{-- NAVBAR / HEADER BISA DI SINI --}}

    <div class="content">
        @yield('content')  {{-- WAJIB ADA INI --}}
    </div>

 @stack('scripts')
</body>
</html>
