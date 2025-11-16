<!-- resources/views/attendee/scanner.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Code Scanner</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Event Check-In Scanner</h1>
            <a href="{{ route('filament.admin.pages.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded">
                Back to Dashboard
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 border-b border-gray-200 bg-indigo-50">
                <h2 class="text-lg font-semibold text-indigo-700">Scan Attendee QR Code</h2>
                <p class="text-sm text-gray-600">Position the QR code inside the scanner area</p>
            </div>
            
            <div class="p-4">
                <!-- QR Scanner Element -->
                <div id="qr-reader" class="mx-auto mb-4" style="max-width: 500px"></div>
                
                <!-- Manual Entry Option -->
                <div class="mt-6 max-w-md mx-auto">
                    <label for="manual-code" class="block text-sm font-medium text-gray-700 mb-1">Or enter code manually:</label>
                    <div class="flex">
                        <input type="text" id="manual-code" class="flex-1 rounded-l-md border shadow-sm focus:border-gray-300 focus:ring focus:ring-gray-200 focus:ring-opacity-50">
                        <button type="button" id="submit-code" class="bg-indigo-500 text-white px-4 py-2 rounded-r-md hover:bg-indigo-600">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Result Container -->
        <div id="result-container" class="mt-6 bg-white rounded-lg shadow-md overflow-hidden hidden">
            <div id="result-header" class="p-4 border-b border-gray-200">
                <h2 id="result-title" class="text-lg font-semibold"></h2>
            </div>
            <div class="p-4" id="result-content">
                <!-- Will be populated with check-in results -->
            </div>
            <div class="bg-gray-50 px-4 py-3 text-right">
                <button type="button" id="scan-again" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                    Scan Another
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const html5QrCode = new Html5Qrcode("qr-reader");
            const resultContainer = document.getElementById('result-container');
            const resultTitle = document.getElementById('result-title');
            const resultContent = document.getElementById('result-content');
            const scanAgainBtn = document.getElementById('scan-again');
            const manualCodeInput = document.getElementById('manual-code');
            const submitCodeBtn = document.getElementById('submit-code');
            
            // Config for QR scanner
            const qrConfig = { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };
            
            // Start scanner
            function startScanner() {
                resultContainer.classList.add('hidden');
                
                html5QrCode.start(
                    { facingMode: "environment" }, 
                    qrConfig, 
                    onScanSuccess, 
                    onScanFailure
                ).catch((err) => {
                    console.log(`Unable to start scanning: ${err}`);
                });
            }
            
            // Process the scanned code
		function processCode(code) {
		    if (!code) return;
		    
		    // Stop scanning while processing
		    html5QrCode.stop().then(() => {
		        console.log('Scanner stopped');
		        
		        // Make API call to check-in endpoint
		        fetch('{{ route("attendee.process-check-in") }}', {
		            method: 'POST',
		            headers: {
		                'Content-Type': 'application/json',
		                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
		            },
		            body: JSON.stringify({ code: code })
		        })
		        .then(response => response.json())
		        .then(data => {
		            console.log('Server Response:', data);  // Ensure data is properly received
				    if (data.success === true) {
				        displayResult(data);  // Only show result if success is true
				    } else {
				        displayResult(data);  // Handle failed cases here as well
				    }
		        })
		        .catch(error => {
		            console.error('Error:', error);
		            displayResult({
		                success: false,
		                message: 'Failed to process check-in. Please try again.'
		            });
		        });
		    }).catch((err) => {
		        console.log(`Unable to stop scanner: ${err}`);
		    });
		}

		// Display check-in result
function displayResult(data) {
    console.log('Displaying result:', data);  // Log the data to confirm it's being passed correctly
    resultContainer.classList.remove('hidden');

    // Strict comparison to true
    if (data.success === true) {
        console.log('Check-in successful!');  // Debug log when success is true
        resultTitle.textContent = 'Check-in Successful';
        resultTitle.className = 'text-lg font-semibold text-green-700';
        resultContent.className = 'p-4 border-b border-gray-200 bg-green-50';
        
        // Display attendee info
        resultContent.innerHTML = `
            <div class="space-y-3">
                <p class="text-xl font-bold">${data.attendee.name}</p>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div class="font-semibold">Event:</div>
                    <div>${data.attendee.event}</div>
                    
                    <div class="font-semibold">Ticket:</div>
                    <div>${data.attendee.ticket}</div>
                    
                    <div class="font-semibold">Status:</div>
                    <div><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">CHECKED IN</span></div>
                    
                    <div class="font-semibold">Check-in Time:</div>
                    <div>${data.attendee.check_in_time}</div>
                </div>
            </div>
        `;
    } else { // If success is false
        console.log('Check-in failed.');  // Debug log when success is false
        resultTitle.textContent = 'Check-in Failed';
        resultTitle.className = 'text-lg font-semibold text-red-700';
        resultContent.className = 'p-4 border-b border-gray-200 bg-red-50';
        
        // Show error message
        let attendeeInfo = '';
        if (data.attendee) {
            attendeeInfo = `
                <div class="mt-3 pt-3 border-t border-gray-200">
                    <p class="text-lg font-semibold">${data.attendee.name}</p>
                    <div class="grid grid-cols-2 gap-2 text-sm mt-2">
                        <div class="font-semibold">Event:</div>
                        <div>${data.attendee.event}</div>
                        
                        <div class="font-semibold">Ticket:</div>
                        <div>${data.attendee.ticket}</div>
                        
                        <div class="font-semibold">Status:</div>
                        <div>${data.attendee.status}</div>
                    </div>
                </div>
            `;
        }
        
        resultContent.innerHTML = `
            <div class="bg-red-50 p-3 rounded">
                <p class="text-red-700">${data.message}</p>
                ${attendeeInfo}
            </div>
        `;
    }
}


            
            // Success callback when QR code is scanned
            function onScanSuccess(decodedText, decodedResult) {
                console.log(`QR Code detected: ${decodedText}`);
                processCode(decodedText);
            }
            
            // Error callback for QR scanner
            function onScanFailure(error) {
                // Handle scan failure, usually ignore
                console.warn(`QR scan error: ${error}`);
            }
            
           
            
            // Handle "Scan Again" button
            scanAgainBtn.addEventListener('click', function() {
                startScanner();
                manualCodeInput.value = '';
            });
            
            // Handle manual code submission
            submitCodeBtn.addEventListener('click', function() {
                const code = manualCodeInput.value.trim();
                if (code) {
                    processCode(code);
                }
            });
            
            // Start scanner on page load
            startScanner();
        });
    </script>
</body>
</html>