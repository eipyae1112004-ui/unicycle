document.getElementById('fileInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profileImage').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('fileButton').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

document.getElementById('cameraButton').addEventListener('click', function() {
    const existingVideo = document.getElementById('videoPreview');
    const existingTakePhotoButton = document.getElementById('takePhotoButton');
    const existingCancelButton = document.getElementById('cancelButton');

    if (existingVideo) existingVideo.remove();
    if (existingTakePhotoButton) existingTakePhotoButton.remove();
    if (existingCancelButton) existingCancelButton.remove();
    
    const constraints = { video: true };
    navigator.mediaDevices.getUserMedia(constraints).then((stream) => {
        const video = document.createElement('video');
        video.id = 'videoPreview';
        video.srcObject = stream;
        video.play();

        const takePhotoButton = document.createElement('button');
        takePhotoButton.id = 'takePhotoButton';
        takePhotoButton.innerText = 'Capture Photo';
        takePhotoButton.classList.add('btn', 'btn-success', 'mt-2');
        
        const cancelButton = document.createElement('button');
        cancelButton.id = 'cancelButton';
        cancelButton.innerText = 'Cancel';
        cancelButton.classList.add('btn', 'btn-danger', 'mt-2', 'ms-2');
        
        const buttonContainer = document.createElement('div');
        buttonContainer.append(takePhotoButton, cancelButton);

        document.getElementById('cameraButton').parentNode.append(video, buttonContainer);

        takePhotoButton.addEventListener('click', function() {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            document.getElementById('profileImage').src = canvas.toDataURL('image/png');
            stream.getTracks().forEach(track => track.stop());
            video.remove();
            takePhotoButton.remove();
            cancelButton.remove();
        });
        
        cancelButton.addEventListener('click', function() {
            stream.getTracks().forEach(track => track.stop());
            video.remove();
            takePhotoButton.remove();
            cancelButton.remove();
        });
        
    }).catch((err) => {
        console.error('Error accessing camera: ', err);
    });
});