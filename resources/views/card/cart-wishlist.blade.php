@extends('layouts.main-layout')
@extends('layouts.scripts-&-styles')


@section('content')

<div class="mobile-menu d-sm-none">
    <ul>
        <li>
            <a href="demo3.php" class="active">
                <i data-feather="home"></i>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="javascript:void(0)">
                <i data-feather="align-justify"></i>
                <span>Category</span>
            </a>
        </li>
        <li>
            <a href="javascript:void(0)">
                <i data-feather="shopping-bag"></i>
                <span>Cart</span>
            </a>
        </li>
        <li>
            <a href="javascript:void(0)">
                <i data-feather="heart"></i>
                <span>Wishlist</span>
            </a>
        </li>
        <li>
            <a href="user-dashboard.php">
                <i data-feather="user"></i>
                <span>Account</span>
            </a>
        </li>
    </ul>
</div>
<style>
    a.disabled,
    a.disabled:hover .fas {
        color: grey !important;
        cursor: not-allowed;
    }
</style>
<section class="breadcrumb-section section-b-space" style="padding-top:20px;padding-bottom:20px;">
    <ul class="circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Wishlist</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- Cart Section Start -->
<section class="wish-list-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 table-responsive">
                <table class="table cart-table wishlist-table">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">image</th>
                            <th scope="col">product name</th>
                            <th scope="col">price</th>
                            <th scope="col">availability</th>
                            <th scope="col">action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($wishlistItems->isEmpty())

                            <tr>
                                <td colspan="5">
                                    <div class="alert alert-danger" role="alert">
                                        Your wishlist is empty
                                    </div>
                                    <a href="{{ route('shop.index') }}" class="btn btn-primary">Continue Shopping</a>
                                </td>
                            </tr>
                            
                        @else
                        @foreach ($wishlistItems as $item )
                        <tr>
                            <td>
                                <a href="details.php">
                                    <img src={{ asset('assets/images/fashion/product/front/'.$item->model->image) }}
                                        class=" blur-up lazyload" alt="">
                                </a>
                            </td>
                            <td>
                                <a href="details.php" class="font-light">{{ $item->name }}</a>
                                <div class="mobile-cart-content row">
                                    <div class="col">
                                        <p>{{ $item->model->stock_status }}</p>
                                    </div>
                                    <div class="col">
                                        <p class="fw-bold">{{ $item->price }}</p>
                                    </div>
                                    <div class="col">
                                        <h2 class="td-color">
                                            <a href="javascript:void(0)" class="icon">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </h2>
                                        <h2 class="td-color">
                                            <a href="cart.php" class="icon">
                                                <i class="fas fa-shopping-cart"></i>
                                            </a>
                                        </h2>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="fw-bold">{{ $item->price }}</p>
                            </td>
                            <td>
                                <p>{{ $item->model->stock_status }}</p>
                            </td>
                            <td>
                                @if ($item->model->stock_status == 'instock')
                                    <a href="javascript:void(0)" onclick="moveWishlistToCart('{{ $item->rowId }}')" class="icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                    
                                @else
                                    <a href="javascript:void(0)" class="icon disabled">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                @endif
                               
                                <a href="javascript:void(0)" onclick="removeFromWishlist('{{ $item->rowId }}')" class="icon">
                                    <i class="fas fa-times"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <a href="javascript:void(0)" onclick="clearWishlist()">Clear All Items</a>
                        </div>
                    </div>
                </table>
            </div>
        </div>
    </div>
    <form id="deleteFromWishlist" action="{{ route("wishlist.deleteItem") }}" method="POST">
        @csrf
        @method('DELETE')
        <input type="hidden" id="rowId" name="rowId" >
    </form>

    <form id="ClearFromWishlist" action="{{ route("wishlist.clearWishlist") }}" method="POST">
        @csrf
        @method('DELETE')
    </form>

    <form id="MoveWishListToCart" action="{{ route("wishlist.moveWishlistTOCart") }}" method="POST">
        @csrf
        @method('POST')
        <input type="hidden" id="rowId" name="rowId" >
    </form>
    
</section>
<!-- Cart Section End -->   


@push('Scripts-Wishlist')

<script>

    function removeFromWishlist(rowId)
        {
            $("#rowId").val(rowId);
            $("#deleteFromWishlist").submit();
        }

    function clearWishlist()
        {
            $("#ClearFromWishlist").submit();
        }

    function moveWishlistToCart(rowId)
        {
            $("#MoveWishListToCart #rowId").val(rowId);
            $("#MoveWishListToCart").submit();
        }

</script>

@endpush

@endsection