<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ config('app.name', 'PMS') }}</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <!-- Google Font: Jakarta -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <!--  -->
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
    <!--  -->
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">

    <!-- daterange picker -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet"
        href="{{ asset('assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet"
        href="{{ asset('assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">

    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-bs4.css') }}">

    <!-- CodeMirror -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/codemirror/theme/monokai.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

</head>
<style>
    :root {
        --primary-900: #0f1733;
        --primary-800: #1C2649;
        --primary-700: #243261;
        --primary-600: #2E5FAA;
        --primary-500: #3d7bd1;
        --accent-500: #E76448;
        --neutral-000: #ffffff;
        --neutral-050: #f7f9fc;
        --neutral-100: #eff2f7;
        --neutral-300: #d6dde8;
        --text-900: #0d1b2a;
        --text-600: #334155;
    }
    .overlay {
        display: none;
        position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 999;
        background: rgba(255, 255, 255, 0.3) url("{{ asset('/images/ajax-loading.gif') }}") center no-repeat;
    }

    body.loading {
        overflow: hidden;
    }

    body {
        font-family: "Plus Jakarta Sans", sans-serif !important;
    }

    body.loading .overlay {
        display: block;
    }

    .custom-sidebar {
        background-color: var(--primary-800) !important;
        color: var(--neutral-000) !important;
        background-image: url("{{ asset('images/backgroundimage.svg') }}") !important;
        background-size: contain !important;
        background-position: bottom center;
    }

    /* Active sidebar link: highlight in grey */
    .custom-sidebar .nav-link.active {
        background-color: #6c757d !important;
    }

    /* Hover effect for sidebar links */
    .custom-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }

    .nav-item a.nav-link p {
        color: #ffffff !important;
    }

    .card.card-info.card-outline {
        border-top: 3px solid var(--primary-800) !important;
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(28, 38, 73, 0.06);
    }

    .card-info:not(.card-outline)>.card-header {
        background: linear-gradient(135deg, var(--primary-800), var(--primary-600));
        color: var(--neutral-000);
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .thead-custom,
    .btn-info,
    .btn-color {
        background-color: var(--primary-800) !important;
        color: var(--neutral-000) !important;
        border-color: var(--primary-800) !important;
    }

    .btn-color:hover {
        filter: brightness(1.05);
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(46, 95, 170, 0.25);
    }

    .btn-outline-color {
        border: 1px solid var(--primary-800) !important;
        color: var(--primary-800) !important;
        background: transparent !important;
    }

    .btn-outline-color:hover {
        background: var(--primary-800) !important;
        color: var(--neutral-000) !important;
    }

    .btn-color.add-btn:focus {
        outline: none;
        border: none;
    }

    .modal-header {
        background-color: var(--neutral-000) !important;
        color: var(--text-900) !important;
        border-bottom: 1px solid var(--neutral-100);
    }

    /* .content-wrapper {
        background-color: #ffffff !important;
    } */

    .modal-header .close {
        color: var(--primary-800) !important;
        opacity: 1;
    }

    .page-item.active .page-link {
        z-index: 3;
        color: var(--neutral-000) !important;
        background-color: var(--primary-600) !important;
        border-color: var(--primary-600) !important;
        box-shadow: 0 6px 16px rgba(46, 95, 170, 0.25);
    }

    .page-item .page-link {
        background-color: var(--neutral-000);
        color: var(--primary-600);
        border: 1px solid var(--neutral-300);
    }

    .select2-container--bootstrap4 .select2-selection--single {
        border: 1px solid var(--neutral-300);
        border-radius: 10px;
        height: 38px;
    }
    .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
    }
    .select2-container--bootstrap4 .select2-results__option--highlighted,
    .select2-container--bootstrap4 .select2-results__option--highlighted.select2-results__option[aria-selected="true"] {
        color: var(--neutral-000);
        background-color: var(--primary-800) !important;
    }

    .daterangepicker .ranges li.active,
    .btn-primary,
    .daterangepicker td.active,
    .daterangepicker td.active:hover {
        background-color: var(--primary-600) !important;
        border-color: var(--primary-600) !important;
    }

    .fa.fa-calendar,
    .far.fa-calendar-alt {
        color: var(--primary-800) !important;
    }

    .dropdown-item:focus,
    .dropdown-item:hover {
        color: var(--neutral-000);
        text-decoration: none;
        background-color: var(--accent-500);
    }

    .table thead th {
        color: var(--neutral-000) !important;
        background: linear-gradient(180deg, var(--primary-600), var(--primary-700)) !important;
        vertical-align: middle;
        white-space: nowrap;
        border: none !important;
    }
    .table tbody tr:hover {
        background-color: rgba(46, 95, 170, 0.06);
    }
    .table td, .table th {
        border-color: var(--neutral-100) !important;
    }

    .icheck-primary>input:first-child:checked+label::before {
        background-color: var(--primary-800) !important;
        border-color: var(--primary-800) !important;
    }

    .icheck-primary:hover input:first-child:checked+label::before {
        border-color: #1C2649 !important;
    }

    .dropdown-item:focus,
    .dropdown-item:hover {
        color: var(--neutral-000);
        text-decoration: none;
        background-color: var(--accent-500);
    }

    ::placeholder {
        font-size: 12px;
    }

    table.dataTable>thead .sorting:before,
    table.dataTable>thead .sorting_asc:before,
    table.dataTable>thead .sorting_desc:before,
    table.dataTable>thead .sorting_asc_disabled:before,
    table.dataTable>thead .sorting_desc_disabled:before {
        right: 1.09em;
        content: "↑"
    }

    .ribbon {
        width: 100%;
        background: var(--primary-800);
        color: #fff;
        padding: 5px 9px;
        margin-bottom: 5px;
        margin-top: 5px;
        font-size: 13px;
        position: relative;
        border-top-left-radius: 0.25rem;
        border-top-right-radius: 0.25rem
    }

    /* Form controls */
    .form-control {
        border-radius: 10px;
        border-color: var(--neutral-300);
    }
    .form-control:focus {
        border-color: var(--primary-600);
        box-shadow: 0 0 0 0.2rem rgba(46, 95, 170, 0.15);
    }

    /* Headings */
    h1,h2,h3,h4,h5,h6 {
        color: var(--text-900);
    }

    .text-secondary { color: var(--text-600) !important; }

    /* Badges for statuses */
    .badge-status { padding: 0.35rem 0.6rem; border-radius: 999px; font-weight: 600; }
    .badge-status.active { background: rgba(46,95,170,0.12); color: var(--primary-700); }
    .badge-status.inactive { background: #f1f5f9; color: #64748b; }
    .badge-status.terminated { background: rgba(231,100,72,0.12); color: var(--accent-500); }

    /* Content background */
    .content-wrapper {
        background: linear-gradient(180deg, var(--neutral-050), var(--neutral-000));
    }

    /* Utility: icon button */
    .btn-icon { display: inline-flex; align-items: center; gap: 6px; }

    .nav.nav-treeview .nav-item .nav-icon {
        font-size: 14px;
        margin-left: 10px;
    }

    .select2-container {
        width: 100% !important;
    }
</style>
