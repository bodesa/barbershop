<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Test - Menz Saloon</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #121212;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        h1 {
            margin-bottom: 10px;
            color: #ff6b00;
        }

        button {
            background: #ff6b00;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            margin-top: 20px;
        }

        button:hover {
            background: #ff812a;
        }

        .output {
            margin-top: 20px;
            text-align: left;
            background: rgba(255, 107, 0, 0.1);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 107, 0, 0.3);
        }

        .output p {
            margin: 10px 0;
        }

        iframe {
            margin-top: 15px;
            border-radius: 10px;
            width: 100%;
        }

        .status {
            margin-top: 15px;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
        }

        .status.success {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
            border: 1px solid #4caf50;
        }

        .status.error {
            background: rgba(244, 67, 54, 0.2);
            color: #f44336;
            border: 1px solid #f44336;
        }

        .status.loading {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid #ffc107;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>📍 Location Test</h1>
        <p>Click the button below to get your current location.</p>

        <button id="getLocationBtn">Use My Current Location</button>

        <div id="statusMessage"></div>

        <div class="output" id="outputSection" style="display: none;">
            <p><strong>Latitude:</strong> <span id="latitude">—</span></p>
            <p><strong>Longitude:</strong> <span id="longitude">—</span></p>
            <p><strong>Google Maps Link:</strong><br>
                <a id="mapsLink" href="#" target="_blank" style="color: #ff6b00; word-break: break-all;">—</a>
            </p>
        </div>

        <iframe id="map" width="100%" height="350" style="border:0; display: none;" allowfullscreen="" loading="lazy"></iframe>
    </div>

    <script>
        const btn = document.getElementById("getLocationBtn");
        const statusDiv = document.getElementById("statusMessage");
        const outputSection = document.getElementById("outputSection");
        const mapFrame = document.getElementById("map");

        btn.addEventListener("click", () => {
            console.log("Button clicked!"); // Debug
            
            if (navigator.geolocation) {
                // Show loading
                statusDiv.innerHTML = '<div class="status loading">⏳ Getting your location...</div>';
                btn.disabled = true;
                btn.textContent = "⏳ Getting location...";
                
                navigator.geolocation.getCurrentPosition(showPosition, showError, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            } else {
                statusDiv.innerHTML = '<div class="status error">❌ Geolocation is not supported by your browser.</div>';
            }
        });

        function showPosition(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            console.log("Location found:", lat, lng); // Debug

            // Update display
            document.getElementById("latitude").textContent = lat.toFixed(6);
            document.getElementById("longitude").textContent = lng.toFixed(6);
            
            // Create maps link
            const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
            document.getElementById("mapsLink").href = mapsUrl;
            document.getElementById("mapsLink").textContent = mapsUrl;

            // Show Google Map embed
            mapFrame.src = `https://www.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
            mapFrame.style.display = "block";
            
            // Show output
            outputSection.style.display = "block";

            // Success message
            statusDiv.innerHTML = '<div class="status success">✅ Location detected successfully!</div>';
            
            // Reset button
            btn.disabled = false;
            btn.textContent = "✅ Location Detected!";
            btn.style.background = "#4caf50";
        }

        function showError(error) {
            console.log("Geolocation error:", error); // Debug
            
            let errorMsg = "";
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg = "❌ You denied the request for location access. Please allow location in your browser settings.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg = "❌ Location information is unavailable. Please check your device settings.";
                    break;
                case error.TIMEOUT:
                    errorMsg = "❌ The request to get your location timed out. Please try again.";
                    break;
                default:
                    errorMsg = "❌ An unknown error occurred.";
                    break;
            }
            
            statusDiv.innerHTML = `<div class="status error">${errorMsg}</div>`;
            
            // Reset button
            btn.disabled = false;
            btn.textContent = "Use My Current Location";
            btn.style.background = "#ff6b00";
        }
    </script>

</body>
</html>