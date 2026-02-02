<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Voice Installation Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-language me-2"></i>Khmer Voice Installation Guide</h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Current Status -->
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle me-2"></i>Current Voice Status</h5>
                            <div id="voice-status">Loading...</div>
                        </div>

                        <!-- Windows Instructions -->
                        <div class="mb-4">
                            <h5><i class="fab fa-windows me-2"></i>Windows 10/11 - Install Khmer Language Pack</h5>
                            <div class="card">
                                <div class="card-body">
                                    <ol>
                                        <li><strong>Open Settings:</strong> Press <kbd>Win + I</kbd></li>
                                        <li><strong>Go to Language:</strong> Click "Time & Language" → "Language & region"</li>
                                        <li><strong>Add Language:</strong> Click "Add a language"</li>
                                        <li><strong>Search for Khmer:</strong> Type "Khmer" or "ខ្មែរ"</li>
                                        <li><strong>Install:</strong> Select "Khmer (Cambodia)" and click "Next" → "Install"</li>
                                        <li><strong>Enable Speech:</strong> After installation, go to "Speech" settings and select Khmer voice</li>
                                        <li><strong>Restart Browser:</strong> Close and reopen your browser</li>
                                    </ol>
                                    <div class="alert alert-success mt-3">
                                        <strong>✅ Result:</strong> You'll get native Khmer TTS voices that sound natural!
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Chrome Extension -->
                        <div class="mb-4">
                            <h5><i class="fab fa-chrome me-2"></i>Chrome Extension Alternative</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p>Install browser extensions for better TTS:</p>
                                    <ul>
                                        <li><strong>SpeakIt!</strong> - Multi-language TTS extension</li>
                                        <li><strong>Read Aloud</strong> - Advanced text-to-speech</li>
                                        <li><strong>Natural Reader</strong> - Premium voices</li>
                                    </ul>
                                    <a href="https://chrome.google.com/webstore/search/text%20to%20speech" 
                                       target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-2"></i>Browse Chrome Web Store
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Online TTS Services -->
                        <div class="mb-4">
                            <h5><i class="fas fa-cloud me-2"></i>Online TTS Services</h5>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Free Services:</h6>
                                            <ul>
                                                <li><strong>Google Translate</strong> - Basic Khmer TTS</li>
                                                <li><strong>ResponsiveVoice</strong> - Web-based TTS</li>
                                                <li><strong>Natural Readers</strong> - Free tier available</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Premium Services:</h6>
                                            <ul>
                                                <li><strong>ElevenLabs</strong> - AI voices (configured in this system)</li>
                                                <li><strong>Amazon Polly</strong> - Neural voices</li>
                                                <li><strong>Google Cloud TTS</strong> - High quality</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Fallback Strategy -->
                        <div class="mb-4">
                            <h5><i class="fas fa-cogs me-2"></i>Current System Fallback Strategy</h5>
                            <div class="card">
                                <div class="card-body">
                                    <p>Our system uses a smart fallback approach:</p>
                                    <ol>
                                        <li><strong>Native Khmer Voice:</strong> If available, uses system Khmer TTS</li>
                                        <li><strong>Asian Language Voices:</strong> Thai, Vietnamese (similar phonetics)</li>
                                        <li><strong>Phonetic Conversion:</strong> Converts Khmer to English phonetics</li>
                                        <li><strong>Simplified Pronunciation:</strong> Ultra-simple English approximation</li>
                                        <li><strong>Text Display:</strong> Shows Khmer text with pronunciation guide</li>
                                    </ol>
                                    <div class="alert alert-info">
                                        <strong>💡 Tip:</strong> Even without Khmer voices, the phonetic system provides 
                                        understandable pronunciation using available voices.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Section -->
                        <div class="mb-4">
                            <h5><i class="fas fa-test-tube me-2"></i>Voice Tools</h5>
                            <div class="card">
                                <div class="card-body text-center">
                                    <p>Use our tools to fix voice issues:</p>
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                        <a href="{{ route('khmer.voice.installer') }}" class="btn btn-primary">
                                            <i class="fas fa-download me-2"></i>Voice Installer & Optimizer
                                        </a>
                                        <button class="btn btn-success" onclick="testKhmerVoice()">
                                            <i class="fas fa-volume-up me-2"></i>Quick Test
                                        </button>
                                        <a href="{{ route('voice.test') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-external-link-alt me-2"></i>Full Test Page
                                        </a>
                                    </div>
                                    <div id="test-result" class="mt-3"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Troubleshooting -->
                        <div class="mb-4">
                            <h5><i class="fas fa-wrench me-2"></i>Troubleshooting</h5>
                            <div class="accordion" id="troubleshootingAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                            No sound at all
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <ul>
                                                <li>Check system volume and browser audio permissions</li>
                                                <li>Try different browsers (Chrome recommended)</li>
                                                <li>Restart browser after installing language packs</li>
                                                <li>Check Windows Speech settings</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                            Poor pronunciation
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#troubleshootingAccordion">
                                        <div class="accordion-body">
                                            <ul>
                                                <li>Install Windows Khmer language pack for best results</li>
                                                <li>Use Chrome browser for better voice selection</li>
                                                <li>Try browser extensions for enhanced TTS</li>
                                                <li>Configure ElevenLabs API for premium voices</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function checkVoiceStatus() {
            if ('speechSynthesis' in window) {
                const voices = speechSynthesis.getVoices();
                const statusDiv = document.getElementById('voice-status');
                
                if (voices.length === 0) {
                    statusDiv.innerHTML = '<span class="text-warning">⏳ Loading voices... Please wait.</span>';
                    return;
                }
                
                const khmerVoices = voices.filter(v => 
                    v.lang.toLowerCase().includes('km') || 
                    v.name.toLowerCase().includes('khmer')
                );
                
                const asianVoices = voices.filter(v => 
                    v.lang.toLowerCase().includes('th') ||
                    v.lang.toLowerCase().includes('vi') ||
                    v.lang.toLowerCase().includes('zh')
                );
                
                let status = '';
                if (khmerVoices.length > 0) {
                    status = `<span class="text-success">✅ ${khmerVoices.length} Khmer voice(s) found!</span><br>`;
                    khmerVoices.forEach(v => {
                        status += `<small class="text-muted">• ${v.name} (${v.lang})</small><br>`;
                    });
                } else if (asianVoices.length > 0) {
                    status = `<span class="text-warning">⚠️ No Khmer voices, but ${asianVoices.length} compatible Asian voice(s) available</span><br>`;
                    status += '<small class="text-muted">System will use phonetic fallback</small>';
                } else {
                    status = '<span class="text-danger">❌ No Khmer or compatible voices found</span><br>';
                    status += '<small class="text-muted">System will use English phonetic approximation</small>';
                }
                
                status += `<br><small class="text-info">Total voices: ${voices.length}</small>`;
                statusDiv.innerHTML = status;
            } else {
                document.getElementById('voice-status').innerHTML = 
                    '<span class="text-danger">❌ Speech synthesis not supported in this browser</span>';
            }
        }
        
        function testKhmerVoice() {
            const resultDiv = document.getElementById('test-result');
            
            if ('speechSynthesis' in window) {
                const testText = 'បានទទួល ២៥.៥០ ដុល្លារ';
                const utterance = new SpeechSynthesisUtterance(testText);
                
                const voices = speechSynthesis.getVoices();
                const khmerVoice = voices.find(v => 
                    v.lang.toLowerCase().includes('km') || 
                    v.name.toLowerCase().includes('khmer')
                );
                
                if (khmerVoice) {
                    utterance.voice = khmerVoice;
                    resultDiv.innerHTML = `<div class="alert alert-success">🔊 Testing with: ${khmerVoice.name}</div>`;
                } else {
                    // Use phonetic fallback
                    utterance.text = 'baan tot-tool pii pram point pram soon dol-laa';
                    utterance.lang = 'en-US';
                    resultDiv.innerHTML = '<div class="alert alert-warning">🔊 Testing with phonetic fallback</div>';
                }
                
                utterance.rate = 0.7;
                utterance.onend = function() {
                    resultDiv.innerHTML += '<div class="alert alert-info">✅ Test completed!</div>';
                };
                
                speechSynthesis.speak(utterance);
            } else {
                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Speech synthesis not available</div>';
            }
        }
        
        // Load voices when page loads
        document.addEventListener('DOMContentLoaded', function() {
            checkVoiceStatus();
            
            // Recheck when voices are loaded
            if ('speechSynthesis' in window) {
                speechSynthesis.onvoiceschanged = checkVoiceStatus;
            }
        });
    </script>
</body>
</html>