
@push('styles')

<link id="rtl-link" rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/bootstrap.css")}}>
<link rel="stylesheet" href={{asset("assets/css/vendors/ion.rangeSlider.min.css")}}>
<link rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/font-awesome.css")}}>
<link rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/feather-icon.css")}}>
<link rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/animate.css")}}>
<link rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/slick/slick.css")}}>
<link rel="stylesheet" type="text/css" href={{asset("assets/css/vendors/slick/slick-theme.css")}}>
<link id="color-link" rel="stylesheet" type="text/css" href={{asset("assets/css/demo4.css")}}>
<link id="color-link" rel="stylesheet" type="text/css" href={{ asset("assets/css/demo2.css") }}>
<style>
    .h-logo {
        max-width: 185px !important;
    }

    .f-logo {
        max-width: 220px !important;
    }

    @media only screen and (max-width: 600px) {
        .h-logo {
            max-width: 110px !important;
        }
    }
</style>

<style>
    header .profile-dropdown ul li {
        display: block;
        padding: 5px 20px;
        border-bottom: 1px solid #ddd;
        line-height: 35px;
    }

    header .profile-dropdown ul li:last-child {
        border-color: #fff;
    }

    header .profile-dropdown ul {
        padding: 10px 0;
        min-width: 250px;
    }

    .name-usr {
        background: #e87316;
        padding: 8px 12px;
        color: #fff;
        font-weight: bold;
        text-transform: uppercase;
        line-height: 24px;
    }

    .name-usr span {
        margin-right: 10px;
    }

    @media (max-width:600px) {
        .h-logo {
            max-width: 150px !important;
        }

        i.sidebar-bar {
            font-size: 22px;
        }

        .mobile-menu ul li a svg {
            width: 20px;
            height: 20px;
        }

        .mobile-menu ul li a span {
            margin-top: 0px;
            font-size: 12px;
        }

        .name-usr {
            padding: 5px 12px;
        }
    }
</style>

<style>
    nav svg {
        height: 20px;
    }
</style>

<style>
    .product-box .product-details h5{
        width: 100%;
    }
</style>

<link rel="stylesheet" href={{asset("assets/css/custom.css")}}>

@stack('stylesPassordReset')


@endpush


@push('stylesPassordReset')

    /* styles.css */
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 300px;
        text-align: center;
    }

    h1 {
        margin-bottom: 20px;
        font-size: 24px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
        text-align: right;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }

    input[type="email"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background-color: #218838;
    }

    #message {
        margin-top: 15px;
        font-size: 14px;
        color: #333;
    }
    
@endpush




@push('scripts')
<script src={{asset("assets/js/jquery-3.5.1.min.js")}}></script>
<script src={{asset("assets/js/bootstrap/bootstrap.bundle.min.js")}}></script>
<script src={{asset("assets/js/feather/feather.min.js")}}></script>
<script src={{asset("assets/js/lazysizes.min.js")}}></script>
<script src={{asset("assets/js/slick/slick.js")}}></script>
<script src={{asset("assets/js/slick/slick-animation.min.js")}}></script>
<script src={{asset("assets/js/slick/custom_slick.js")}}></script>
<script src={{asset("assets/js/price-filter.js")}}></script>
<script src={{asset("assets/js/ion.rangeSlider.min.js")}}></script>
<script src={{asset("assets/js/filter.js")}}></script>
<script src={{asset("assets/js/newsletter.js")}}></script>
<script src={{asset("assets/js/cart_modal_resize.js")}}></script>
<script src={{asset("assets/js/bootstrap/bootstrap-notify.min.js")}}></script>
<script src={{asset("assets/js/theme-setting.js")}}></script>
<script src={{asset("assets/js/script.js")}}></script>
<script>
    $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip()
    });
</script>
@stack('Scripts-filter')
@stack('Scripts-UpdateQuantity')
@stack('Scripts-Wishlist')
@endpush