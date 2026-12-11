<!-- ================= AGE VERIFICATION MODAL ================= -->

<div class="modal fade"
    id="ageVerificationModal"
    tabindex="-1"
    aria-labelledby="ageVerificationModalLabel"
    aria-hidden="true"
    data-bs-backdrop="static"
    data-bs-keyboard="false">

    <div class="modal-dialog modal-dialog-centered age-modal-dialog">

        <div class="modal-content age-modal-content">





            <div class="modal-header">

                <h5 class="modal-title popup_modal_title_new ageVerificationModalLabel" id="exampleModalLabel"> <img src="http://127.0.0.1:8000/../assets/app/img/smallsmsicon.png" class="custompopicon"> Access Age-Restricted Content </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="http://127.0.0.1:8000/assets/app/img/newcross.png" class="img-fluid img_resize_in_smscreen"></span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">

                <p class="age-modal-description">
                    By proceeding with the age assurance process, I confirm
                    that I am requesting access to Age-Restricted content
                    and warrant that I am over 18 years of age, in accordance
                    with our
                    <a href="#" class="age-terms-link">Terms of Use</a>.
                </p>

                <!-- Error Alert -->
                <div id="age-verification-error"
                    class="alert alert-danger alert-dismissible fade
                     {{ session('error_verification') ? 'show' : 'd-none' }}"
                    role="alert">

                    <span id="age-error-text">
                        {{ session('error_verification') }}
                    </span>



                </div>

                <!-- Option Heading -->
                <p class="age-option-heading">
                    Choose an option below
                </p>

                <!-- Verification Buttons -->
                <div class="age-verification-actions">

                    <!-- Camera Verification -->
                    <button type="button" class="age-verify-camera" onclick="openCameraModal(event)">
                    Confirm with Camera
                    </button>

                    <!-- Google Verification -->
                    <a href="{{ route('age.google.redirect') }}"
                        id="ageGoogleVerificationBtn"
                        class="age-verify-google">

                        Confirm with Google

                    </a>

                </div>

                <!-- Security Message -->
                <div class="age-modal-footer-text">
                    Your age verification information is handled securely.
                </div>

            </div>

        </div>

    </div>

</div>



<div id="cameraVerificationModal" class="custom-modal-overlay">
    <div class="custom-modal-box">
        <h3>Camera Verification</h3>
        <p style="font-size: 13px; color: #aaa;">Please follow the instructions on screen.</p>

        <!-- Video & Feedback Overlay -->
        <div class="video-preview-wrapper">
            <video id="modalWebcamStream" autoplay muted playsinline></video>
            <div id="verification-feedback">Initializing camera...</div>
        </div>

        <!-- Start & Close Buttons -->
        <div class="modal-actions">
            <button type="button" class="modal-btn-start" onclick="startCameraProcess()">Start</button>
            <button type="button" class="modal-btn-close" onclick="closeCameraModal()">Close</button>
        </div>
    </div>
</div>



<style>
    #age-error-text {
        font-size: 18px;
    }

    
    #ageVerificationModal .age-modal-dialog {
        width: calc(100% - 30px) !important;
        max-width: 700px !important;
        margin: 1.75rem auto;
    }

    
    #ageVerificationModal .age-modal-content {
        background: #ffffff !important;
        color: #fff !important;
        border: none !important;
        border-radius: 10px !important;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.20);
    }

    
    #ageVerificationModal .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        background: #0C223D;
        border-bottom: 1px solid #eeeeee;
    }

    #ageVerificationModal .modal-title {
        color: #fff !important;
        font-size: 19px;
        font-weight: 600;
        margin: 0;
    }

   
    #ageVerificationModal .modal-body {
        padding: 28px 30px !important;
        background: #ffffff;
    }

    
    #ageVerificationModal .age-modal-description {
        color: #555555 !important;
        font-size: 16px;
        line-height: 1.7;
        text-align: center;
        margin-bottom: 25px;
    }

    
    #ageVerificationModal .age-terms-link {
        color: #0d6efd !important;
        text-decoration: none;
        font-weight: 500;
    }

    #ageVerificationModal .age-terms-link:hover {
        text-decoration: underline;
    }

   
    #ageVerificationModal .age-option-heading {
        text-align: center;
        color: #777777;
        font-size: 15px;
        margin-bottom: 20px;
    }

    
    #ageVerificationModal .age-verification-actions {
        display: flex !important;
        flex-direction: row !important;
        align-items: stretch;
        justify-content: center;
        gap: 15px;
        width: 100%;
    }

    
    #ageVerificationModal .age-verification-actions .age-verify-camera,
    #ageVerificationModal .age-verification-actions .age-verify-google {

        display: inline-flex !important;
        align-items: center;
        justify-content: center;

        flex: 1 1 0;
        width: 50%;
        min-width: 0;
        min-height: 46px;

        padding: 12px 10px !important;
        margin: 0 !important;

        border-radius: 6px !important;

        font-family: inherit;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;

        text-align: center;
        text-decoration: none !important;

        white-space: normal;
        cursor: pointer;

        box-sizing: border-box;
        vertical-align: middle;
    }

    
    #ageVerificationModal .age-verify-camera {
        background: #ffffff !important;
        color: #0d6efd !important;
        border: 1px solid #0d6efd !important;
    }

    #ageVerificationModal .age-verify-camera:hover {
        background: #0d6efd !important;
        color: #ffffff !important;
    }

   
    #ageVerificationModal .age-verify-google {
        background: #dc3545 !important;
        color: #ffffff !important;
        border: 1px solid #dc3545 !important;
    }

    #ageVerificationModal .age-verify-google:hover {
        background: #bb2d3b !important;
        color: #ffffff !important;
    }

    
    #ageVerificationModal .age-modal-footer-text {
        text-align: center;
        color: #888888;
        font-size: 12px;
        margin-top: 22px;
    }

    
    #ageVerificationModal #age-verification-error {
        font-size: 14px;
        text-align: left;
        margin-bottom: 20px;
    }

   
    @media (max-width: 575px) {

        #ageVerificationModal .age-modal-dialog {
            width: calc(100% - 24px) !important;
            margin: 12px auto;
        }

        #ageVerificationModal .modal-header {
            padding: 16px;
        }

        #ageVerificationModal .modal-title {
            font-size: 16px;
        }

        #ageVerificationModal .modal-body {
            padding: 22px 18px !important;
        }

        #ageVerificationModal .age-modal-description {
            font-size: 14px;
        }

        #ageVerificationModal .age-verification-actions {
            flex-direction: column !important;
            gap: 10px;
        }

        #ageVerificationModal .age-verification-actions .age-verify-camera,
        #ageVerificationModal .age-verification-actions .age-verify-google {
            width: 100%;
            flex: none;
            min-height: 44px;
        }

    }


   
    .age-verify-camera {
        padding: 12px 24px;
        font-size: 16px;
        background: #6366f1;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    
    .custom-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        /* Hidden by default */
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

   
    .custom-modal-box {
        background: #222;
        color: #fff;
        padding: 25px;
        border-radius: 8px;
        width: 480px;
        max-width: 90%;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    
    .video-preview-wrapper {
        position: relative;
        margin: 15px 0;
        background: #000;
        border-radius: 6px;
        overflow: hidden;
        display: flex;
        justify-content: center;
    }

    .video-preview-wrapper video {
        width: 100%;
        height: auto;
        max-height: 360px;
        object-fit: cover;
        display: block;
    }

   
    #verification-feedback {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(0, 0, 0, 0.85);
        color: #fff;
        padding: 8px 16px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
        white-space: nowrap;
    }

   
    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 20px;
    }

    .modal-btn-start {
        background: #4caf50;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    .modal-btn-close {
        background: #f44336;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api@latest/dist/face-api.min.js"></script>
<script>


     //////// Google Age Verification //////////////////                
    function openAgeVerificationModal(event, key = null) 
    {

        if (event) {
            event.preventDefault();
        }

        const currentUrl = window.location.pathname + window.location.search + window.location.hash;
        const googleBtn = document.getElementById('ageGoogleVerificationBtn');

        if (googleBtn) {

            const baseUrl = "{{ route('age.google.redirect') }}";
            const googleUrl = new URL(baseUrl, window.location.origin);
            googleUrl.searchParams.set('redirect', currentUrl);
            googleBtn.href = googleUrl.toString();
        }


        const modalElement = document.getElementById('ageVerificationModal');
        const myModal = bootstrap.Modal.getOrCreateInstance(modalElement);
        myModal.show();
    }



    function showAgeVerificationError(message) {
        const errorContainer = document.getElementById('age-verification-error');
        const errorText = document.getElementById('age-error-text');

        if (!errorContainer || !errorText) {
            return;
        }

        errorText.textContent = message;

        errorContainer.classList.remove('d-none');
        errorContainer.classList.add('show');
    }

    document.addEventListener("DOMContentLoaded", function() {
        @if(session('error_verification'))
        const modalElement = document.getElementById('ageVerificationModal');
        if (modalElement) {
            const myModal = bootstrap.Modal.getOrCreateInstance(modalElement);
            myModal.show();
        }
        @endif

    });




    //////// Camera Age Verification //////////////////
    let activeCameraStream = null;
    let detectionInterval = null;
    let isProcessing = false;

    const modal = document.getElementById('cameraVerificationModal');
    const video = document.getElementById('modalWebcamStream');
    const feedbackElement = document.getElementById('verification-feedback');


    async function openCameraModal(event) {

        alert('Camera Verification will start here');
        return false;
                    
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        modal.style.display = 'flex';
        feedbackElement.innerText = "Requesting camera access...";

        try {
            activeCameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: 640,
                    height: 480,
                    facingMode: "user"
                }
            });
            video.srcObject = activeCameraStream;
            feedbackElement.innerText = "Click 'Start' to begin.";
        } catch (error) {
            console.error("Camera access error:", error);
            alert("Unable to access the camera. Please check your browser permissions.");
            closeCameraModal();
        }
    }


    async function startCameraProcess() {
        if (isProcessing) return;
        isProcessing = true;

        feedbackElement.innerText = "Loading AI models...";

        try {
            await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
            await faceapi.nets.ageGenderNet.loadFromUri('/models');
            await faceapi.nets.faceExpressionNet.loadFromUri('/models');
            await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
            feedbackElement.innerText = "Position your face in view...";


            detectionInterval = setInterval(async () => {
                const allDetections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                    .withFaceLandmarks()
                    .withAgeAndGender()
                    .withFaceExpressions();

                if (allDetections.length > 1) {
                    feedbackElement.innerText = "Please make only single face";
                    return;
                }

                if (allDetections.length === 0) {
                    feedbackElement.innerText = "No face detected. Look at the camera.";
                    return;
                }

                const detection = allDetections[0];
                const age = Math.round(detection.age);
                const expressions = detection.expressions;
                const landmarks = detection.landmarks;


                if (expressions.happy < 0.60) {
                    feedbackElement.innerText = "Please smile :)";
                    return;
                }


                const leftEye = landmarks.getLeftEye();
                const rightEye = landmarks.getRightEye();
                const eyeDeltaY = Math.abs(leftEye[0].y - rightEye[0].y);
                if (eyeDeltaY > 12) {
                    feedbackElement.innerText = "Make your face straight";
                    return;
                }


                feedbackElement.innerText = "Just hang on... Verifying age...";


                if (age >= 18) {
                    clearInterval(detectionInterval);
                    feedbackElement.innerText = "Verified! Redirecting...";
                    sendVerificationToBackend(age);
                } else {
                    clearInterval(detectionInterval);
                    feedbackElement.innerText = "Verification failed: Must be 18+";
                    setTimeout(closeCameraModal, 3000);
                }
            }, 200);

        } catch (err) {
            console.error("Detailed Model loading error:", err);
            feedbackElement.innerText = "Error: " + (err.message || "Failed to load models");
            isProcessing = false;
        }
    }


    function sendVerificationToBackend(estimatedAge) {
        fetch('/verify-age', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    age: estimatedAge
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                }
            })
            .catch(error => console.error("Backend error:", error));
    }


    function closeCameraModal() {

        if (detectionInterval) {
            clearInterval(detectionInterval);
            detectionInterval = null;
        }

        isProcessing = false;
        if (activeCameraStream) {
            activeCameraStream.getTracks().forEach(track => track.stop());
            activeCameraStream = null;
        }

        if (video) {
            video.srcObject = null;
        }

        if (modal) {
            modal.style.display = 'none';
        }

        if (document.activeElement) {
            document.activeElement.blur();
        }
    }
</script>