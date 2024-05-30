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
            let mediaRecorder;
            let recordedChunks = [];
            let videoBase64 = "";
            let imageBase64 = "";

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
                    alert(`navigator.getUserMedia error:${e.toString()}`);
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
                        videoBase64 = reader.result;
                        // Dividir la cadena en dos partes usando ','
                        var base64Parts = videoBase64.split(',');

                        // Si hay al menos dos partes (la declaración de tipo de archivo y los datos base64)
                        if (base64Parts.length === 2) {
                            // La segunda parte del array (índice 1) contiene los datos base64
                            videoBase64 = base64Parts[1];

                        } else {
                            // Si no hay al menos dos partes, la cadena base64 está en un formato inesperado
                            console.log("Formato de cadena base64 no válido");
                        }
                        console.log(videoBase64);

                        // Re-enable the capture button and hide the recording message
                        snap.disabled = false;
                        recordingMessage.style.display = 'none';

                        // Check if both video and image are available to enable the validate button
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
                        imageBase64 = reader.result;
                        // Dividir la cadena en dos partes usando ','
                        var base64Parts = imageBase64.split(',');

                        // Si hay al menos dos partes (la declaración de tipo de archivo y los datos base64)
                        if (base64Parts.length === 2) {
                            // La segunda parte del array (índice 1) contiene los datos base64
                            imageBase64 = base64Parts[1];

                        } else {
                            // Si no hay al menos dos partes, la cadena base64 está en un formato inesperado
                            console.log("Formato de cadena base64 no válido");
                        }

                        console.log(imageBase64);

                        // Check if both video and image are available to enable the validate button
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

            validateButton.addEventListener("click", function() {
    // Deshabilita el botón de validar
    validateButton.disabled = true;
    // Deshabilita el botón de iniciar grabación
    snap.disabled = true;

    if (videoBase64 && imageBase64) {
        var uri = "{{ $uri }}";
        console.log(uri)
        var data = {
            action: 3,
            image: imageBase64,
            video: videoBase64,
        };
		var baseUrl = window.location.origin;
			console.log(baseUrl)
        $.ajax({
            url: baseUrl + '/' + 'aprende/validate',
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            success: function(response) {
                console.log('Success:', response);
                var uri = "{{ $uri }}";
                console.log(uri)

                // Decode the String
                var decodedString = atob(uri);
                console.log(decodedString); // Outputs: "Hello World!"
                if (response.status == true) {
                    window.location = baseUrl + decodedString
					alert('Validación Exitosa');
                } else {
                    history.back();
					alert('Validación Erronea');
                }
            },
            error: function(error) {
                console.log('Error:', error);
                alert('Error en la validación: ' + error);
            },
            complete: function() {
                // Habilita el botón de validar
                validateButton.disabled = false;
                // Habilita el botón de iniciar grabación
                snap.disabled = false;
            }
        });
    } else {
        alert('Por favor capture el video y cargue la imagen antes de validar.');
    }
});
        });
    </script>
@stop
