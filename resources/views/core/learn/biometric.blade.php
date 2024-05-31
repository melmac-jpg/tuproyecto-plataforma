@extends('core.learn.learn')
@section('learn.content')
    {{-- Navbar template --}}

    <!-- Stream video via webcam -->
    <div class="container">
        <div class="row">
            <div class="large-12 mobile-12 columns filters">
                <h2>Validación Biofacial</h2>
                <div id="video-biofacial">
                    <!-- Stream video via webcam -->
                    <div class="img-action">
                        <img src="https://s3.us-west-2.amazonaws.com/static-dev.tuproyecto.com/biofacial/asentir_cabeza.png"
                            alt="documento frontal" width="100px" />
                        <h5>Mueve la cabeza hacia arriba y abajo</h5>
                    </div>
                    <div class="video-wrap">
                        <video id="video" playsinline autoplay></video>
                        <div id="video-guide">
                            <div id="face-position"></div>
                        </div>
                    </div>

                    <!-- Trigger canvas web API -->
                    <div class="controller">
                        <button id="snap">Iniciar Grabación</button>
                        <span id="recording-message" style="display:none;">Grabando...</span>
                    </div>

                </div>
                <hr>
                <div class="document-capture" id="document-capture">
                    <h5>Imagen frontal de su cédula</h5>
                    <img src="https://s3.us-west-2.amazonaws.com/static-dev.tuproyecto.com/biofacial/documento_frontal.png"
                        alt="documento frontal" width="15%" />
                    <input type="file" id="document-input" accept="image/png" />
                </div>

                <div class="send-information" id="send-information">
                    <button id="validate" disabled>Validar</button>
                </div>

                <!-- Webcam video snapshot -->
                <canvas id="canvas" width="640" height="480"></canvas>
            </div>
        </div>
    </div>

	<!-- Modal HTML -->
	<div id="modal" class="modal">
		<div class="modal-content">
			<span class="close-button">&times;</span>
			<p id="modal-message"></p>
			<button id="modal-ok-button" class="modal-ok-button">OK</button>
		</div>
	</div>


    <style>
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
            text-align: center;
            margin-top: 15px;
        }

        .video-wrap,
        .controller,
        .document-capture,
        canvas {
            margin-bottom: 20px;
        }

        .video-wrap video {
            max-width: 100%;
            height: auto;
        }

        .document-capture {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .document-capture>* {
            margin-bottom: 10px;
        }

        .document-capture input[type="file"] {
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 4px;
            width: 100%;
            max-width: 300px;
        }

        canvas {
            display: block;
            margin: 0 auto;
        }

        #video-biofacial {
            text-align: center;
        }

        .video-wrap {
            position: relative;
            margin: 0 auto;
            margin-top: 15px;
            margin-bottom: 15px;
            width: 400px;
            height: 225px;
        }

        #video {
            width: 400px;
            height: 225px;
            border: 1px solid #c7c7c7;
            border-radius: 15px;

            -webkit-box-shadow: 6px 9px 39px 0px rgba(161, 161, 161, 1);
            -moz-box-shadow: 6px 9px 39px 0px rgba(161, 161, 161, 1);
            box-shadow: 6px 9px 39px 0px rgba(161, 161, 161, 1);
        }

        #video-guide {
            position: absolute;
            width: 400px;
            height: 225px;
            border-radius: 15px;
            z-index: 1;
            top: 0;
        }

        #face-position {
            width: 180px;
            height: 200px;
            margin: 0 auto;
            border-right: 5px solid #c7c7c7;
            border-left: 5px solid #c7c7c7;
            border-radius: 40%;
            display: flex;
            margin-top: 9px;
        }

        .img-action {
            margin: 0 auto;
            max-width: 400px;
            border: 1px solid #c7c7c7;
            border-radius: 15px;
            padding-top: 15px;
        }

		/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    background-color: #fefefe;
    margin: 15% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
    max-width: 400px;
    border-radius: 10px;
    text-align: center;
}

.close-button {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close-button:hover,
.close-button:focus {
    color: black;
    text-decoration: none;
    cursor: pointer;
}

.modal-ok-button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 20px;
}

.modal-ok-button:hover {
    background-color: #45a049;
}

    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const snap = document.getElementById("snap");
    const recordingMessage = document.getElementById("recording-message");
    const documentInput = document.getElementById("document-input");
    const validateButton = document.getElementById("validate");
    const modal = document.getElementById("modal");
    const modalMessage = document.getElementById("modal-message");
    const closeButton = document.querySelector(".close-button");
    const modalOkButton = document.getElementById("modal-ok-button");
    let mediaRecorder;
    let recordedChunks = [];
    let videoBase64 = "";
    let imageBase64 = "";
    let redirectUrl = "";  // Store the redirect URL

    // Show modal function
    function showModal(message, redirect = null) {
        modalMessage.textContent = message;
        modal.style.display = "block";
        redirectUrl = redirect;  // Set the redirect URL
    }

    // Hide modal function
    closeButton.addEventListener("click", function() {
        modal.style.display = "none";
    });

    modalOkButton.addEventListener("click", function() {
        modal.style.display = "none";
        if (redirectUrl) {
            window.location = redirectUrl;
        }
    });

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };

    const constraints = {
        audio: false,
        video: {
            width: 1280,
            height: 720
        }
    };

    // Access webcam
    async function init() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia(constraints);
            handleSuccess(stream);
        } catch (e) {
            console.log(e.toString());
            showModal(`navigator.getUserMedia error: ${e.toString()}`);
        }
    }

    // Success
    function handleSuccess(stream) {
        window.stream = stream;
        video.srcObject = stream;

        mediaRecorder = new MediaRecorder(stream, {
            mimeType: 'video/webm; codecs=vp9'
        });

        mediaRecorder.ondataavailable = function(event) {
            if (event.data.size > 0) {
                recordedChunks.push(event.data);
            }
        };

        mediaRecorder.onstop = function() {
            const blob = new Blob(recordedChunks, {
                type: 'video/webm'
            });
            const reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function() {
                videoBase64 = reader.result.split(',')[1]; // Obtener solo los datos base64
                console.log(videoBase64);

                snap.disabled = true; // Disable the snap button after recording
                recordingMessage.style.display = 'none';

                checkValidationReady();
            };
        };
    }

    // Load init
    init();

    // Start recording and stop after 4 seconds
    snap.addEventListener("click", function() {
        recordedChunks = [];
        snap.disabled = true;
        recordingMessage.style.display = 'inline';
        mediaRecorder.start();
        setTimeout(() => {
            mediaRecorder.stop();
        }, 4000);
    });

    // Convert image to base64
    documentInput.addEventListener("change", function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onloadend = function() {
                imageBase64 = reader.result.split(',')[1]; // Obtener solo los datos base64
                console.log(imageBase64);

                checkValidationReady();
            };
        }
    });

    // Check if both video and image are available to enable the validate button
    function checkValidationReady() {
        if (videoBase64 && imageBase64) {
            validateButton.disabled = false;
        }
    }

    // Disable the snap button if videoBase64 already has data
    if (videoBase64) {
        snap.disabled = true;
    }

    validateButton.addEventListener("click", function() {
        validateButton.disabled = true;
        snap.disabled = true;

        if (videoBase64 && imageBase64) {
            var uri = "{{ $uri }}";
            console.log(uri);
            var data = {
                action: 3,
                image: imageBase64,
                video: videoBase64,
            };
            var baseUrl = window.location.origin;
            console.log(baseUrl);
            $.ajax({
                url: baseUrl + '/aprende/validate',
                type: 'POST',
                data: JSON.stringify(data),
                contentType: 'application/json',
                success: function(response) {
                    console.log('Success:', response);
                    var uri = "{{ $uri }}";
                    console.log(uri);
                    var decodedString = atob(uri);
                    console.log(decodedString);

                    if (response.status === true) {
                        showModal('Validación Exitosa', baseUrl + decodedString);
                    } else {
                        showModal('Validación Erronea');

                        setTimeout(history.back(), 4000);
                    }
                },
                error: function(error) {
                    console.log('Error:', error);
                    showModal('Error en la validación');
                    setTimeout(history.back(), 4000);
                },
                complete: function() {
                    validateButton.disabled = false;
                    // No need to re-enable snap button here since it should remain disabled
                }
            });
        } else {
            showModal('Por favor capture el video y cargue la imagen antes de validar.');
        }
    });
});



    </script>
@stop
