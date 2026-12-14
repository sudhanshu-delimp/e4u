function openAgeVerificationModal(event, key = null) {

    if (event) {
        event.preventDefault();
    }

    // Get the current page URL, including query parameters and hash.
    const currentUrl = window.location.pathname
        + window.location.search
        + window.location.hash;

    // Get Google verification button using its ID.
    const googleBtn = document.getElementById('ageGoogleVerificationBtn');

    if (googleBtn) {

        const baseUrl = "{{ route('age.google.redirect') }}";

        // Build redirect URL safely.
        const googleUrl = new URL(baseUrl, window.location.origin);

        googleUrl.searchParams.set('redirect', currentUrl);

        googleBtn.href = googleUrl.toString();
    }

    // Open Bootstrap modal.
    const modalElement = document.getElementById('ageVerificationModal');

    const myModal = bootstrap.Modal.getOrCreateInstance(modalElement);

    myModal.show();
}


    // Common function to display errors.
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


    // Auto-open modal if Google verification returns an error.
    document.addEventListener("DOMContentLoaded", function () {
        @if(session('error_verification'))
            const modalElement = document.getElementById('ageVerificationModal');
            if (modalElement) {
                const myModal = bootstrap.Modal.getOrCreateInstance(modalElement);
                myModal.show();
            }
        @endif

    });








// const modal = document.getElementById('camera-modal');
// const video = document.getElementById('webcam');
// let mediaStream = null;

// // Open modal and immediately start camera preview (or wait for 'Start')
// async function openCameraModal() {
//     modal.style.display = 'flex';
    
//     try {
//         // Request webcam access and assign to video element
//         mediaStream = await navigator.mediaDevices.getUserMedia({ video: { width: 400, height: 300 } });
//         video.srcObject = mediaStream;
//     } catch (error) {
//         console.error("Camera access error:", error);
//         alert("Unable to access the camera. Please check your permissions.");
//         closeCameraModal();
//     }
// }

// // Triggered when the user clicks "Start" inside the modal
// function startVerificationProcess() {
//     console.log("Verification process started...");
    
//     // Put your frame-capture or verification logic here
    
//     // Close modal and cleanup after processing
//     closeCameraModal();
// }

// // Triggered when the user clicks "Cancel" or closes the modal
// function closeCameraModal() {
//     // Stop all active video tracks to turn off the camera light
//     if (mediaStream) {
//         mediaStream.getTracks().forEach(track => track.stop());
//         mediaStream = null;
//     }
    
//     video.srcObject = null;
//     modal.style.display = 'none';
// }