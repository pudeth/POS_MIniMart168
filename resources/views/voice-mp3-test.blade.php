<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice MP3 Test - Microsoft Piseth</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-file-audio me-2"></i>Voice MP3 Generator
                            <small class="float-end">🎤 Microsoft Piseth Voice</small>
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Voice Status -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-microphone me-2"></i>Voice Status</h6>
                            <div id="voice-status">Checking for Microsoft Piseth voice...</div>
                        </div>

                        <!-- Receipt Simulation -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Receipt Total ($)</label>
                            <input type="number" id="receipt-total" class="form-control" value="25.50" step="0.01" min="0">
                            <small class="text-muted">This will generate Khmer voice: "បានទទួល [amount] ដុល្លារ"</small>
                        </div>

                        <!-- Khmer Text Preview -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Khmer Text (Auto-generated)</label>
                            <div id="khmer-preview" class="form-control bg-light" style="min-height: 60px;">
                                សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។ សរុបទាំងអស់ ២៥.៥០ ដុល្លារ។ អរគុណសម្រាប់ការទិញ!
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button id="test-voice-btn" class="btn btn-info btn-lg" onclick="testVoiceOnly()">
                                <i class="fas fa-play me-2"></i>Test Voice (Microsoft Piseth)
                            </button>
                            
                            <button id="generate-mp3-btn" class="btn btn-success btn-lg" onclick="generateAndSendMP3()">
                                <i class="fas fa-file-audio me-2"></i>Generate Voice.mp3 & Send to Telegram
                            </button>
                        </div>
                        
                        <!-- Results -->
                        <div id="result" class="mt-4"></div>
                        
                        <!-- Audio Player -->
                        <div id="audio-player" class="mt-4" style="display: none;">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h6>Generated Audio:</h6>
                                    <audio id="audio-element" controls class="w-100">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="mt-4">
                            <h6>📋 Instructions:</h6>
                            <ol class="small">
                                <li><strong>Install Microsoft Piseth Voice:</strong> Go to Windows Settings → Time & Language → Speech → Manage voices → Add voices → Download Khmer (Cambodia)</li>
                                <li><strong>Test Voice:</strong> Click "Test Voice" to hear Microsoft Piseth speak Khmer</li>
                                <li><strong>Generate MP3:</strong> Click "Generate Voice.mp3" to create audio file and send to Telegram</li>
                                <li><strong>Check Telegram:</strong> Voice message will appear in your configured Telegram chat</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentVoice = null;

        // Check for Microsoft Piseth voice
        function checkVoiceStatus() {
            const voices = speechSynthesis.getVoices();
            const statusDiv = document.getElementById('voice-status');
            
            // Find Microsoft Piseth voice
            const pisethVoice = voices.find(voice => 
                voice.name.toLowerCase().includes('piseth') ||
                (voice.lang.toLowerCase().includes('km') && voice.name.toLowerCase().includes('microsoft'))
            );
            
            if (pisethVoice) {
                currentVoice = pisethVoice;
                statusDiv.innerHTML = `
                    <div class="text-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Microsoft Piseth Found!</strong><br>
                        <small>Voice: ${pisethVoice.name} (${pisethVoice.lang})</small>
                    </div>
                `;
            } else {
                // Check for any Khmer voice
                const khmerVoice = voices.find(voice => 
                    voice.lang.toLowerCase().includes('km') ||
                    voice.name.toLowerCase().includes('khmer')
                );
                
                if (khmerVoice) {
                    currentVoice = khmerVoice;
                    statusDiv.innerHTML = `
                        <div class="text-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Khmer Voice Found (Not Piseth)</strong><br>
                            <small>Voice: ${khmerVoice.name} (${khmerVoice.lang})</small>
                        </div>
                    `;
                } else {
                    statusDiv.innerHTML = `
                        <div class="text-danger">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>No Khmer Voice Found</strong><br>
                            <small>Please install Microsoft Piseth voice from Windows Settings</small>
                        </div>
                    `;
                }
            }
        }

        // Update Khmer text preview
        function updateKhmerPreview() {
            const total = document.getElementById('receipt-total').value;
            const khmerText = `សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។ សរុបទាំងអស់ ${total} ដុល្លារ។ អរគុណសម្រាប់ការទិញ!`;
            document.getElementById('khmer-preview').innerText = khmerText;
        }

        // Test voice only
        function testVoiceOnly() {
            if (!currentVoice) {
                showResult('danger', 'No Khmer voice available. Please install Microsoft Piseth voice.');
                return;
            }

            const btn = document.getElementById('test-voice-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Speaking...';
            
            const khmerText = document.getElementById('khmer-preview').innerText;
            
            const utterance = new SpeechSynthesisUtterance(khmerText);
            utterance.voice = currentVoice;
            utterance.lang = currentVoice.lang;
            utterance.rate = 0.8;
            utterance.pitch = 1.0;
            utterance.volume = 1.0;
            
            utterance.onend = function() {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showResult('success', `Voice test completed with ${currentVoice.name}!`);
            };
            
            utterance.onerror = function(event) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                showResult('danger', `Voice test failed: ${event.error}`);
            };
            
            speechSynthesis.cancel();
            setTimeout(() => speechSynthesis.speak(utterance), 100);
        }

        // Generate MP3 and send to Telegram
        async function generateAndSendMP3() {
            if (!currentVoice) {
                showResult('danger', 'No Khmer voice available. Please install Microsoft Piseth voice.');
                return;
            }

            const btn = document.getElementById('generate-mp3-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating MP3...';
            
            try {
                const total = parseFloat(document.getElementById('receipt-total').value);
                const khmerText = document.getElementById('khmer-preview').innerText;
                
                // Create mock receipt data
                const receiptData = {
                    items: [
                        { name: 'Sample Product', quantity: 1, total: total.toFixed(2) }
                    ],
                    subtotal: total.toFixed(2),
                    discount: '0.00',
                    points_used: '0.00',
                    total: total.toFixed(2),
                    paid: total.toFixed(2),
                    change: '0.00',
                    points_earned: Math.floor(total).toString()
                };
                
                // Generate audio blob
                btn.innerHTML = '<i class="fas fa-microphone me-2 voice-indicator"></i>Recording Voice...';
                const audioBlob = await generateAudioBlob(khmerText);
                
                if (audioBlob) {
                    btn.innerHTML = '<i class="fas fa-upload me-2"></i>Sending to Telegram...';
                    
                    // Convert to base64 and send
                    const audioBase64 = await blobToBase64(audioBlob);
                    await sendToTelegram(receiptData, total, audioBase64);
                    
                    showResult('success', 'Voice MP3 generated and sent to Telegram successfully!');
                    
                    // Show audio player
                    showAudioPlayer(URL.createObjectURL(audioBlob));
                } else {
                    throw new Error('Failed to generate audio');
                }
                
            } catch (error) {
                console.error('MP3 generation error:', error);
                showResult('danger', 'Failed to generate MP3: ' + error.message);
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        }

        // Generate audio blob using Web Audio API
        async function generateAudioBlob(text) {
            return new Promise((resolve, reject) => {
                try {
                    // Create audio context
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const mediaStreamDestination = audioContext.createMediaStreamDestination();
                    
                    // Create MediaRecorder
                    const mediaRecorder = new MediaRecorder(mediaStreamDestination.stream, {
                        mimeType: 'audio/webm;codecs=opus'
                    });
                    
                    const audioChunks = [];
                    
                    mediaRecorder.ondataavailable = (event) => {
                        if (event.data.size > 0) {
                            audioChunks.push(event.data);
                        }
                    };
                    
                    mediaRecorder.onstop = () => {
                        const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                        audioContext.close();
                        resolve(audioBlob);
                    };
                    
                    mediaRecorder.onerror = (error) => {
                        audioContext.close();
                        reject(new Error('Recording failed: ' + error.message));
                    };

                    // Start recording
                    mediaRecorder.start();
                    
                    // Create speech utterance
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.voice = currentVoice;
                    utterance.lang = currentVoice.lang;
                    utterance.rate = 0.8;
                    utterance.pitch = 1.0;
                    utterance.volume = 1.0;
                    
                    utterance.onend = () => {
                        setTimeout(() => {
                            mediaRecorder.stop();
                        }, 500);
                    };
                    
                    utterance.onerror = (event) => {
                        mediaRecorder.stop();
                        reject(new Error('Speech synthesis failed: ' + event.error));
                    };
                    
                    // Start speech
                    speechSynthesis.cancel();
                    setTimeout(() => {
                        speechSynthesis.speak(utterance);
                    }, 100);
                    
                } catch (error) {
                    reject(new Error('Audio setup failed: ' + error.message));
                }
            });
        }

        // Convert blob to base64
        async function blobToBase64(blob) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => {
                    const base64 = reader.result.split(',')[1];
                    resolve(base64);
                };
                reader.onerror = () => reject(new Error('Failed to convert blob to base64'));
                reader.readAsDataURL(blob);
            });
        }

        // Send to Telegram
        async function sendToTelegram(receiptData, total, audioBase64) {
            const response = await fetch('/voice/telegram-mp3', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    receipt: receiptData,
                    total: total,
                    audio_data: audioBase64
                })
            });
            
            const data = await response.json();
            
            if (!data.success) {
                throw new Error(data.message || 'Failed to send to Telegram');
            }
            
            return data;
        }

        // Show result message
        function showResult(type, message) {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            
            setTimeout(() => {
                resultDiv.innerHTML = '';
            }, 10000);
        }

        // Show audio player
        function showAudioPlayer(audioUrl) {
            const playerDiv = document.getElementById('audio-player');
            const audioElement = document.getElementById('audio-element');
            
            audioElement.src = audioUrl;
            playerDiv.style.display = 'block';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Check voices when available
            if ('speechSynthesis' in window) {
                speechSynthesis.onvoiceschanged = checkVoiceStatus;
                setTimeout(checkVoiceStatus, 1000);
            }
            
            // Update preview when total changes
            document.getElementById('receipt-total').addEventListener('input', updateKhmerPreview);
            
            // Initial preview update
            updateKhmerPreview();
        });
    </script>
</body>
</html>