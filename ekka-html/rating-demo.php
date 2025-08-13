@php
$cart_added = [];
@endphp
<!-- Shop content Start -->
<div class="shop-pro-content">
    <div class="shop-pro-inner">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 mb-6 pro-gl-content">
                <div class="ec-product-inner">
                    @php
                    $product_url = route('product', $product->slug);
                    if ($product->auction_product == 1) {
                    $product_url = route('auction-product', $product->slug);
                    }
                    @endphp
                    <div class="ec-pro-image-outer">
                        <div class="ec-pro-image">
                            <a href="{{ $product_url }}" class="image">
                                <img class="main-image" src="{{ $product->thumbnail != null ? my_asset($product->thumbnail->file_name) : asset('assets/img/placeholder.jpg') }}" alt="{{ $product->getTranslation('name') }}" title="{{ $product->getTranslation('name') }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/placeholder.jpg') }}';">
                            </a>
                            <!-- <span class="percentage">20%</span> -->
                            <!-- Discount percentage tag -->
                            @if (discount_in_percentage($product) > 0)
                            <span class="percentage raghav123">-{{ discount_in_percentage($product) }}%</span>
                            @endif
                            <!-- Wholesale tag -->
                            @if ($product->wholesale_product)
                            <span class="absolute-top-left fs-11 text-white fw-700 px-2 lh-1-8 ml-1 mt-1" style="background-color: #455a64; @if (discount_in_percentage($product) > 0) top:25px; @endif">
                                {{ translate('Wholesale') }}
                            </span>
                            @endif
                            <!-- <a href="#" class="quickview" data-link-action="quickview" title="Quick view" data-bs-toggle="modal" data-bs-target="#ec_quickview_modal"><img src="assets/demo/images/icons/quickview.svg" class="svg_img pro_svg" alt="" /></a> -->
                            <!-- <div class="ec-pro-actions">
                                <a href="compare.html" class="ec-btn-group compare" title="Compare"><img src="assets/demo/images/icons/compare.svg" class="svg_img pro_svg" alt="" /></a>
                                <button title="Add To Cart" class=" add-to-cart"><img src="assets/demo/images/icons/cart.svg" class="svg_img pro_svg" alt="" /> Add To Cart</button>
                                <a class="ec-btn-group wishlist" title="Wishlist"><img src="assets/demo/images/icons/wishlist.svg" class="svg_img pro_svg" alt="" /></a>
                            </div> -->
                            @if ($product->auction_product == 0)
                            <div class="ec-pro-actions">
                                <a href="javascript:void(0)" onclick="addToCompare({{ $product->id  }})" data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" class="ec-btn-group compare" title="Compare"><img src="{{ asset ('assets/images/icons/compare.svg')}}" class="svg_img pro_svg" alt="" /></a>
                                <button title="Add To Cart" class="add-to-cart" @if (Auth::check()) onclick="showAddToCartModal({{ $product->id  }})" @else onclick="showLoginModal()" @endif>
                                    <img src="{{ asset ('assets/images/icons/cart.svg')}}" class="svg_img pro_svg" alt="" />{{ translate('Add to Cart') }}</button>
                                <!-- <span class="cart-btn-text">                                   
                                </span> -->
                                <a href="javascript:void(0)" class="ec-btn-group wishlist" onclick="addToWishList({{ $product->id  }})" data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" title="Wishlist"><img src="{{ asset ('assets/images/icons/wishlist.svg')}}" class="svg_img pro_svg" alt="" /></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="ec-pro-content">

                        <h5 class="ec-pro-title"><a href="{{ $product_url }}"><a href="{{ $product_url }}" title="{{ $product->getTranslation('name') }}">{{ $product->getTranslation('name') }}</a></a></h5>
                        <!-- <div class="ec-pro-rating">
                            <i class="ecicon eci-star fill"></i>
                            <i class="ecicon eci-star fill"></i>
                            <i class="ecicon eci-star fill"></i>
                            <i class="ecicon eci-star fill"></i>
                            <i class="ecicon eci-star"></i>
                        </div> -->
                        @php
                        $ProductReviewTotal = $product->reviews->count();
                        $productdRating = 0;
                        $AvgRating = 0;
                        @endphp
                        @if ($ProductReviewTotal > 0)
                        @foreach ($product->reviews as $review)
                        @php $productdRating += $review->rating; @endphp
                        @endforeach
                        @php
                        $AvgRating = $productdRating / $ProductReviewTotal;
                        @endphp
                        @endif
                        <div class="ec-pro-rating">
                            <span class="rating rating-mr-1">
                                {{ renderStarRating($AvgRating) }}
                            </span>
                        </div>
                        <div class="ec-pro-list-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum is simply dutmmy text ever since the 1500s, when an unknown printer took a galley.</div>
                        <span class="ec-price">
                            <!-- <span class="old-price">$27.00</span>
                            <span class="new-price">$22.00</span> -->
                            @if ($product->auction_product == 0)
                            <!-- Previous price -->
                            @if (home_base_price($product) != home_discounted_base_price($product))
                            <div class="old-price">
                                <del class="fw-400 text-secondary mr-1">{{ home_base_price($product) }}</del>
                            </div>
                            @endif
                            <!-- price -->
                            <div class="">
                                <span class="new-price">{{ home_discounted_base_price($product) }}</span>
                            </div>
                            @endif
                            @if ($product->auction_product == 1)
                            <!-- Bid Amount -->
                            <div class="">
                                <span class="bid-price">{{ single_price($product->starting_bid) }}</span>
                            </div>
                            @endif
                        </span>
                        <!-- <div class="ec-pro-option">
                            <div class="ec-pro-color">
                                <span class="ec-pro-opt-label">Color</span>
                                <ul class="ec-opt-swatch ec-change-img">
                                    <li class="active"><a href="#" class="ec-opt-clr-img" data-src="assets/demo/images/product-image/6_1.jpg" data-src-hover="assets/demo/images/product-image/6_1.jpg" data-tooltip="Gray"><span style="background-color:#e8c2ff;"></span></a></li>
                                    <li><a href="#" class="ec-opt-clr-img" data-src="assets/demo/images/product-image/6_2.jpg" data-src-hover="assets/demo/images/product-image/6_2.jpg" data-tooltip="Orange"><span style="background-color:#9cfdd5;"></span></a></li>
                                </ul>
                            </div>
                            <div class="ec-pro-size">
                                <span class="ec-pro-opt-label">Size</span>
                                <ul class="ec-opt-size">
                                    <li class="active"><a href="#" class="ec-opt-sz" data-old="$25.00" data-new="$20.00" data-tooltip="Small">S</a></li>
                                    <li><a href="#" class="ec-opt-sz" data-old="$27.00" data-new="$22.00" data-tooltip="Medium">M</a></li>
                                    <li><a href="#" class="ec-opt-sz" data-old="$30.00" data-new="$25.00" data-tooltip="Large">X</a></li>
                                    <li><a href="#" class="ec-opt-sz" data-old="$35.00" data-new="$30.00" data-tooltip="Extra Large">XL</a></li>
                                </ul>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Ec Pagination Start -->
    <div class="ec-pro-pagination">
        <span>Showing 1-12 of 21 item(s)</span>
        <ul class="ec-pro-pagination-inner">
            <li><a class="active" href="#">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li><a href="#">4</a></li>
            <li><a href="#">5</a></li>
            <li><a class="next" href="#">Next <i class="ecicon eci-angle-right"></i></a></li>
        </ul>
    </div>
    <!-- Ec Pagination End -->
</div>
<!--Shop content End -->