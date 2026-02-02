<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voice AI Test - Khmer TTS</title>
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
                        <h4 class="mb-0"><i class="fas fa-microphone me-2"></i>Voice AI Test - Khmer TTS</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="form-label">Test Amount ($)</label>
                            <input type="number" id="test-amount" class="form-control" value="25.50" step="0.01">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">Generated Khmer Text</label>
                            <div id="khmer-display" class="form-control bg-light" style="min-height: 60px; font-size: 1.2rem;">
                                Click "Generate Khmer" to see the text
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button id="generate-btn" class="btn btn-info btn-lg" onclick="generateKhmerText()">
                                <i class="fas fa-language me-2"></i>Generate Khmer Text
                            </button>
                            
                            <button id="speak-btn" class="btn btn-success btn-lg" onclick="speakKhmerText()" disabled>
                                <i class="fas fa-volume-up me-2"></i>Speak Khmer (Browser TTS)
                            </button>
                            
                            <button id="audio-btn" class="btn btn-warning btn-lg" onclick="generateAudioFile()" disabled>
                                <i class="fas fa-microphone me-2"></i>Generate Audio File
                            </button>
                            
                            <button id="telegram-btn" class="btn btn-primary btn-lg" onclick="sendTestTelegram()" disabled>
                                <i class="fab fa-telegram-plane me-2"></i>Send Test to Telegram
                            </button>
                        </div>
                        
                        <div id="status" class="mt-4"></div>
                        
                        <div class="mt-4">
                            <h6>Available Voices:</h6>
                            <div id="voices-list" class="small text-muted">Loading voices...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentKhmerText = '';
        
        function generateKhmerText() {
            const amount = parseFloat(document.getElementById('test-amount').value) || 0;
            const btn = document.getElementById('generate-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
            
            fetch('/voice/synthesize-khmer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    text: `Total amount is ${amount} dollars`,
                    total: amount
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    currentKhmerText = data.khmer_text;
                    document.getElementById('khmer-display').innerHTML = `
                        <strong>Khmer:</strong> ${data.khmer_text}<br>
                        <strong>Phonetic:</strong> ${data.phonetic}<br>
                        <strong>English:</strong> ${data.original_text}<br>
                        <strong>Amount:</strong> $${data.total}
                    `;
                    document.getElementById('speak-btn').disabled = false;
                    document.getElementById('audio-btn').disabled = false;
                    document.getElementById('telegram-btn').disabled = false;
                    showStatus('success', 'Khmer text generated successfully!');
                } else {
                    showStatus('danger', 'Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showStatus('danger', 'Failed to generate Khmer text');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
        
        function speakKhmerText() {
            if (!currentKhmerText) {
                showStatus('warning', 'Please generate Khmer text first');
                return;
            }
            
            const btn = document.getElementById('speak-btn');
            const originalHtml = btn.innerHTML;
            
            if ('speechSynthesis' in window) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Speaking...';
                
                const utterance = new SpeechSynthesisUtterance(currentKhmerText);
                
                // Try to find Khmer voice
                const voices = speechSynthesis.getVoices();
                const khmerVoice = voices.find(voice => 
                    voice.lang.includes('km') || 
                    voice.name.toLowerCase().includes('khmer') ||
                    voice.name.toLowerCase().includes('cambodian')
                );
                
                if (khmerVoice) {
                    utterance.voice = khmerVoice;
                    showStatus('info', `Using voice: ${khmerVoice.name} (${khmerVoice.lang})`);
                } else {
                    utterance.lang = 'km-KH';
                    showStatus('warning', 'No Khmer voice found, using default with Khmer language code');
                }
                
                utterance.rate = 0.8;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
                
                utterance.onend = function() {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    showStatus('success', 'Speech completed!');
                };
                
                utterance.onerror = function(event) {
                    console.error('Speech error:', event);
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    showStatus('danger', 'Speech synthesis failed: ' + event.error);
                };
                
                speechSynthesis.speak(utterance);
            } else {
                showStatus('danger', 'Speech synthesis not supported in this browser');
            }
        }
        
        function generateAudioFile() {
            if (!currentKhmerText) {
                showStatus('warning', 'Please generate Khmer text first');
                return;
            }
            
            const btn = document.getElementById('audio-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating Audio...';
            
            fetch('/voice/generate-audio', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    text: currentKhmerText,
                    use_phonetic: true
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.audio_url) {
                    showStatus('success', `Audio file generated! <a href="${data.audio_url}" target="_blank">Play Audio</a>`);
                    
                    // Auto-play the generated audio
                    const audio = new Audio(data.audio_url);
                    audio.play().catch(err => {
                        console.error('Auto-play failed:', err);
                        showStatus('info', 'Audio generated but auto-play blocked. Click the link above to play.');
                    });
                } else if (data.fallback) {
                    showStatus('warning', 'Audio generation service unavailable. Using browser TTS fallback.');
                    speakKhmerText(); // Fallback to browser TTS
                } else {
                    showStatus('danger', 'Audio generation failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showStatus('danger', 'Failed to generate audio file. Using browser TTS fallback.');
                speakKhmerText(); // Fallback to browser TTS
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
        
        function sendTestTelegram() {
            const amount = parseFloat(document.getElementById('test-amount').value) || 0;
            const btn = document.getElementById('telegram-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            
            const testReceipt = {
                items: [
                    { name: 'Test Product 1', quantity: 2, total: '10.00' },
                    { name: 'Test Product 2', quantity: 1, total: '15.50' }
                ],
                subtotal: amount.toFixed(2),
                discount: '0.00',
                points_used: '0.00',
                total: amount.toFixed(2),
                paid: (amount + 5).toFixed(2),
                change: '5.00',
                points_earned: Math.floor(amount / 10)
            };
            
            fetch('/voice/telegram', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    receipt: testReceipt,
                    total: amount
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showStatus('success', 'Test receipt sent to Telegram successfully!<br>Khmer: ' + data.khmer_text);
                } else {
                    showStatus('danger', 'Error: ' + data.message);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showStatus('danger', 'Failed to send to Telegram');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
        
        function showStatus(type, message) {
            const statusDiv = document.getElementById('status');
            statusDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            setTimeout(() => {
                statusDiv.innerHTML = '';
            }, 5000);
        }
        
        function loadVoices() {
            if ('speechSynthesis' in window) {
                const voices = speechSynthesis.getVoices();
                const voicesList = document.getElementById('voices-list');
                
                if (voices.length > 0) {
                    // Categorize voices
                    const khmerVoices = voices.filter(v => 
                        v.lang.toLowerCase().includes('km') || 
                        v.name.toLowerCase().includes('khmer') ||
                        v.name.toLowerCase().includes('cambodian')
                    );
                    
                    const asianVoices = voices.filter(v => 
                        v.lang.toLowerCase().includes('th') ||
                        v.lang.toLowerCase().includes('vi') ||
                        v.lang.toLowerCase().includes('zh') ||
                        v.lang.toLowerCase().includes('ja') ||
                        v.lang.toLowerCase().includes('ko') ||
                        v.lang.toLowerCase().includes('my')
                    );
                    
                    const femaleVoices = voices.filter(v => 
                        v.name.toLowerCase().includes('female') ||
                        v.name.toLowerCase().includes('woman') ||
                        v.name.toLowerCase().includes('girl')
                    );
                    
                    let html = '';
                    
                    if (khmerVoices.length > 0) {
                        html += '<div class="alert alert-success p-2 mb-2">';
                        html += '<strong>✅ Khmer Voices Found:</strong><br>';
                        khmerVoices.forEach(voice => {
                            html += `• ${voice.name} (${voice.lang})<br>`;
                        });
                        html += '</div>';
                    } else {
                        html += '<div class="alert alert-warning p-2 mb-2">';
                        html += '<strong>⚠️ No Khmer voices found.</strong><br>';
                        html += 'Using fallback strategy with phonetic pronunciation.';
                        html += '</div>';
                    }
                    
                    if (asianVoices.length > 0) {
                        html += '<div class="alert alert-info p-2 mb-2">';
                        html += '<strong>🌏 Asian Language Voices (Good for Khmer):</strong><br>';
                        asianVoices.slice(0, 5).forEach(voice => {
                            html += `• ${voice.name} (${voice.lang})<br>`;
                        });
                        if (asianVoices.length > 5) {
                            html += `... and ${asianVoices.length - 5} more<br>`;
                        }
                        html += '</div>';
                    }
                    
                    if (femaleVoices.length > 0) {
                        html += '<div class="alert alert-light p-2 mb-2">';
                        html += '<strong>👩 Female Voices (Clearer pronunciation):</strong><br>';
                        femaleVoices.slice(0, 3).forEach(voice => {
                            html += `• ${voice.name} (${voice.lang})<br>`;
                        });
                        if (femaleVoices.length > 3) {
                            html += `... and ${femaleVoices.length - 3} more<br>`;
                        }
                        html += '</div>';
                    }
                    
                    html += `<small class="text-muted"><strong>Total voices available:</strong> ${voices.length}</small><br>`;
                    html += '<details class="mt-2"><summary class="text-primary">Show all voices</summary>';
                    html += '<div class="mt-2" style="max-height: 200px; overflow-y: auto;">';
                    voices.forEach(voice => {
                        const isRecommended = 
                            voice.lang.toLowerCase().includes('km') ||
                            voice.lang.toLowerCase().includes('th') ||
                            voice.lang.toLowerCase().includes('vi') ||
                            voice.name.toLowerCase().includes('female');
                        
                        html += `<small class="${isRecommended ? 'text-success fw-bold' : 'text-muted'}">`;
                        html += `${isRecommended ? '⭐ ' : ''}${voice.name} (${voice.lang})`;
                        html += `</small><br>`;
                    });
                    html += '</div></details>';
                    
                    voicesList.innerHTML = html;
                } else {
                    voicesList.innerHTML = '<div class="alert alert-danger">No voices loaded yet. Try refreshing the page.</div>';
                }
            } else {
                voicesList.innerHTML = '<div class="alert alert-danger">Speech synthesis not supported in this browser.</div>';
            }
        }
        
        // Load voices when page loads and when voices change
        document.addEventListener('DOMContentLoaded', loadVoices);
        if ('speechSynthesis' in window) {
            speechSynthesis.onvoiceschanged = loadVoices;
        }
    </script>
</body>
</html>