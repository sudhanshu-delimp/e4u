<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/lightbox/css/glightbox.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/lightbox/css/lightbox.css?v1.02') }}">
<style>
    .gallery-skeleton {
      display: grid;
      grid-template-columns: 1.9fr repeat(3, 1fr);
      grid-template-rows: repeat(2, 1fr);
      gap: 14px;
      padding: 16px;
      background: #ffffff;
      border-radius: 16px;
      width: 100%;
      max-width: 1000px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .skeleton-card {
      position: relative;
      border-radius: 12px;
      background: #e5e5e5;
      overflow: hidden;
      aspect-ratio: 1 / 1.05;
    }

    .skeleton-main {
      grid-row: span 2;
      aspect-ratio: auto;
      height: 100%;
    }

    /* Shimmer animation */
    .skeleton-card::after {
      content: "";
      position: absolute;
      inset: 0;
      transform: translateX(-100%);
      background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, .85),
        transparent
      );
      animation: shimmer 1.5s infinite;
    }

    /* Bottom-right pill placeholder ("Unverified" badge) */
    .skeleton-pill {
      position: absolute;
      bottom: 12px;
      right: 12px;
      width: 112px;
      height: 34px;
      border-radius: 8px;
      background: #c9c9c9;
      z-index: 1;
    }

    /* Top-right circle placeholder (shield icon badge) */
    .skeleton-circle {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #c9c9c9;
      z-index: 1;
    }

    @keyframes shimmer {
      100% {
        transform: translateX(100%);
      }
    }

    /* Responsive layout for mobile/tablet */
    @media (max-width: 768px) {
      .gallery-skeleton {
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: auto;
      }

      .skeleton-main {
        grid-column: span 2;
        grid-row: span 1;
        aspect-ratio: 4 / 3;
      }
    }
</style>
@if(empty($advertiser))
<div class="modal fade upload-modal " id="viewThumbnail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h5 class="modal-title" id="exampleModalLabel">
                    <img src="{{asset('assets/dashboard/img/view-img.png')}}" class="custompopicon">
                    My Photos
                </h5>
                </ul>
                <button type="button" class="p-0" data-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('assets/app/img/newcross.png') }}" class="img-fluid img_resize_in_smscreen">
                </button>
            </div>
            <div class="modal-body">
                <div class="gallery-skeleton d-none" aria-label="Loading gallery">
                <!-- Large Left Card -->
                <div class="skeleton-card skeleton-main">
                <div class="skeleton-pill"></div>
                </div>

                <!-- Right 3x2 Grid Cards -->
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                <div class="skeleton-card"><div class="skeleton-circle"></div></div>
                </div>
                <div id="gallery" class="photos-grid-container gallery">
                    @endif
                    <div class="main-photo img-box">
                        @if(isset($advertiser))
                            @php
                                 $media = $advertiser->gallerymediaPositionDetail(1);
                                 $media_status = getMediaVerificationDataBigIcon($media->varified ?? 0);
                            @endphp
                            <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                            <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                            </a>
                            @if(!empty($media->path))
                                <div class="hover-overlay">
                                    <span>Click me!</span>
                                </div>
                                <div class="verify_icon imgStatus" data-tooltip="{{ $media_status['label'] }}">
                                    <img src="{{ $media_status['icon'] }}">                            
                                </div>
                            @endif
                        @endif
                    </div>
                    <div class="sub">
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(2);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">                                
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(3);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(4);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(5);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(6);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div class="img-box">
                            @if(isset($advertiser))
                                @php
                                    $media = $advertiser->gallerymediaPositionDetail(7);
                                    $media_status = getMediaVerificationDataSmallIcon($media->varified ?? 0);
                                @endphp
                                <a href="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" class="glightbox image-wrapper" data-gallery="escort-gallery">
                                        <img src="{{ !empty($media->path) ? asset($media->path) : asset('images/no_img_placeholder.png') }}" alt="thumbnail">
                                </a>
                                @if(!empty($media->path))
                                    <div class="hover-overlay">
                                        <span>Click me!</span>
                                    </div>
                                    <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                        <img src="{{ $media_status['icon'] }}">
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                    @if(empty($advertiser))
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@prepend('script')
<script src="{{ asset('assets/app/lightbox/js/glightbox.min.js') }}"> </script>
<script src="{{ asset('assets/app/lightbox/js/script.js') }}"> </script>
<script>
    let activeButton = null;
    $('#viewThumbnail').on('show.bs.modal', function (event) {
    const button = $(event.relatedTarget);
    const modal = $(this);
    const skeleton = modal.find('.gallery-skeleton');
    const gallery = modal.find('#gallery');

    const advertiserId = button.data('advertiser-id');
    const advertiserType = button.data('advertiser-type');
    const memberId = button.data('member-id');

    const modalTooltips = [
        
        {
            element: '.imgStatus',
            text: (target) => target.dataset.tooltip,
            position: 'top',
            align: 'center'
        },
        {
            element: '.imgStatus2',
            text: (target) => target.dataset.tooltip,
            position: 'left',
            align: 'center'
        },
    ];

    button.addClass('active');
    activeButton = button;

    

    const url = `{{ route('common.advertiser-profile-gallery', [
        'advertiser_type' => '__ADVERTISER_TYPE__',
        'advertiser_id' => '__ADVERTISER_ID__'
    ]) }}`
    .replace('__ADVERTISER_TYPE__', encodeURIComponent(advertiserType))
    .replace('__ADVERTISER_ID__', encodeURIComponent(advertiserId));

    // Reset previous content
    gallery.empty();
    skeleton.removeClass('d-none');

    $.ajax({
        url: url,
        type: 'GET',

        success: function (response, textStatus, xhr) {
            if (response.status) {
                gallery.html(response.html);
                initializeLightbox();
                modalTooltips.forEach(({element,text, position,align,color}) => {
                    addTooltip(element, text, position, align, color);
                });
            }
        },

        error: function (xhr, status, error) {
            displaySwal(xhr);
        },

        complete: function (xhr, status) {
            skeleton.addClass('d-none');
        }
    });
});

$('#viewThumbnail').on('hide.bs.modal', function () {
     if (activeButton) {
        activeButton.removeClass('active');
        activeButton = null;
    }
});



     
</script>
@endprepend