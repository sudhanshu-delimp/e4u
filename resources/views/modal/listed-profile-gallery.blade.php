<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/lightbox/css/glightbox.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/app/lightbox/css/lightbox.css?v1.02') }}">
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
                            <div class="hover-overlay">
                            <span>Click me!</span>
                            </div>
                            <div class="verify_icon imgStatus" data-tooltip="{{ $media_status['label'] }}">
                            <img src="{{ $media_status['icon'] }}">                            
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                <img src="{{ $media_status['icon'] }}">                                
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                <img src="{{ $media_status['icon'] }}">
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                <img src="{{ $media_status['icon'] }}">
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                <img src="{{ $media_status['icon'] }}">
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                               <img src="{{ $media_status['icon'] }}">
                            </div>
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
                            <div class="hover-overlay">
                                <span>Click me!</span>
                            </div>
                            <div class="verify_icon_sm imgStatus2" data-tooltip="{{ $media_status['label'] }}">
                                <img src="{{ $media_status['icon'] }}">
                            </div>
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
    $('#viewThumbnail').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget);
        let advertiserId = button.data('advertiser-id');
        let advertiserType = button.data('advertiser-type');
        let modal = $(this);
        modal.find('#listingModalContent').html(`<div class="text-center p-3">Loading...</div>`);
        $.ajax({
            url: `{{ route('common.advertiser-profile-gallery', [
            'advertiser_type' => '__ADVERTISER_TYPE__',
            'advertiser_id' => '__ADVERTISER_ID__'
            ]) }}`
            .replace('__ADVERTISER_TYPE__', encodeURIComponent(advertiserType))
            .replace('__ADVERTISER_ID__', encodeURIComponent(advertiserId)),
            type: 'GET',
            before: function(){
                showLoadingPopup();
            },
            success: function(response, textStatus, xhr) {
                modal.find('#gallery').html(response.html);
                initializeLightbox();
                Swal.close();
            },
            error: function(xhr, status, error) {
                displaySwal(xhr);
            }
        });

    });
</script>
@endprepend