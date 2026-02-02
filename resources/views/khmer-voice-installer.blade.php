<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Voice Installer & Optimizer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <h4 class="mb-0">
                            <i class="fas fa-download me-2"></i>Khmer Voice Installer & Optimizer
                            <small class="float-end">🎯 Fix "No Khmer voices found"</small>
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Current Status -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-microphone me-2"></i>Voice Status</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="voice-status">
                                            <div class="text-center">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Checking...</span>
                                                </div>
                                                <p class="mt-2">Analyzing voices...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="fas fa-cog me-2"></i>System Info</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="system-info">
                                            <small><strong>Browser:</strong> <span id="browser-info">Detecting...</span></small><br>
                                            <small><strong>Platform:</strong> <span id="platform-info">Detecting...</span></small><br>
                                            <small><strong>TTS Support:</strong> <span id="tts-support">Checking...</span></small><br>
                                            <small><strong>Total Voices:</strong> <span id="total-voices">0</span></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Installation Methods -->
                        <div class="row mb-4">
                            <!-- Windows Method -->
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="fab fa-windows me-2"></i>Windows Installation</h6>
                                    </div>
                                    <div class="card-body">
                                        <ol class="small">
                                            <li>Press <kbd>Win + I</kbd> → Settings</li>
                                            <li>Go to "Time & Language"</li>
                                            <li>Click "Language & region"</li>
                                            <li>Click "Add a language"</li>
                                            <li>Search for "Khmer" or "ខ្មែរ"</li>
                                            <li>Install "Khmer (Cambodia)"</li>
                                            <li>Restart browser</li>
                                        </ol>
                                        <button class="btn btn-info btn-sm w-100" onclick="openWindowsSettings()">
                                            <i class="fas fa-external-link-alt me-2"></i>Open Windows Settings
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Browser Extension Method -->
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-warning text-dark">
                                        <h6 class="mb-0"><i class="fas fa-puzzle-piece me-2"></i>Browser Extensions</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <strong>Recommended Extensions:</strong>
                                        </div>
                                        <ul class="small">
                                            <li><strong>SpeakIt!</strong> - Multi-language TTS</li>
                                            <li><strong>Read Aloud</strong> - Advanced voices</li>
                                            <li><strong>Natural Reader</strong> - Premium TTS</li>
                                        </ul>
                                        <button class="btn btn-warning btn-sm w-100" onclick="openChromeStore()">
                                            <i class="fab fa-chrome me-2"></i>Browse Extensions
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Voice Optimization -->
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h6 class="mb-0"><i class="fas fa-sliders-h me-2"></i>Voice Optimization</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Current Best Voice:</h6>
                                        <div id="best-voice" class="p-3 bg-light rounded">
                                            <div class="text-center text-muted">
                                                <i class="fas fa-search fa-2x mb-2"></i>
                                                <p>Analyzing voices...</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Optimization Settings:</h6>
                                        <div class="mb-2">
                                            <label class="form-label small">Speech Rate:</label>
                                            <input type="range" class="form-range" id="speech-rate" min="0.1" max="2" step="0.1" value="0.6">
                                            <small class="text-muted">Current: <span id="rate-value">0.6</span></small>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small">Pitch:</label>
                                            <input type="range" class="form-range" id="speech-pitch" min="0.5" max="2" step="0.1" value="1.0">
                                            <small class="text-muted">Current: <span id="pitch-value">1.0</span></small>
                                        </div>
                                        <button class="btn btn-primary btn-sm w-100" onclick="testOptimizedVoice()">
                                            <i class="fas fa-play me-2"></i>Test Optimized Voice
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Section -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-vial me-2"></i>Voice Testing</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Test Text (Khmer):</label>
                                    <textarea id="test-text" class="form-control" rows="2">បានទទួល ២៥.៥០ ដុល្លារ។ អរគុណសម្រាប់ការទិញ!</textarea>
                                </div>
                                <div class="d-grid gap-2 d-md-flex">
                                    <button class="btn btn-success" onclick="testKhmerVoice()">
                                        <i class="fas fa-volume-up me-2"></i>Test Khmer Voice
                                    </button>
                                    <button class="btn btn-info" onclick="testPhoneticVoice()">
                                        <i class="fas fa-language me-2"></i>Test Phonetic Voice
                                    </button>
                                    <button class="btn btn-warning" onclick="testAllVoices()">
                                        <i class="fas fa-list me-2"></i>Test All Voices
                                    </button>
                                </div>
                                <div id="test-results" class="mt-3"></div>
                            </div>
                        </div>

                        <!-- Voice List -->
                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h6 class="mb-0"><i class="fas fa-list me-2"></i>Available Voices</h6>
                            </div>
                            <div class="card-body">
                                <div id="voice-list" style="max-height: 300px; overflow-y: auto;">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                                        <p>Loading voice list...</p>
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
        let voices = [];
        let bestVoice = null;

        function detectSystem() {
            const browserInfo = navigator.userAgent;
            const platform = navigator.platform;
            
            document.getElementById('browser-info').textContent = 
                browserInfo.includes('Chrome') ? 'Chrome' :
                browserInfo.includes('Firefox') ? 'Firefox' :
                browserInfo.includes('Safari') ? 'Safari' :
                browserInfo.includes('Edge') ? 'Edge' : 'Unknown';
                
            document.getElementById('platform-info').textContent = platform;
            document.getElementById('tts-support').textContent = 
                'speechSynthesis' in window ? '✅ Supported' : '❌ Not Supported';
        }

        function analyzeVoices() {
            voices = speechSynthesis.getVoices();
            document.getElementById('total-voices').textContent = voices.length;

            if (voices.length === 0) {
                document.getElementById('voice-status').innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>No voices loaded yet.</strong><br>
                        <small>Try refreshing the page or waiting a moment.</small>
                    </div>
                `;
                return;
            }

            // Categorize voices
            const khmerVoices = voices.filter(v => 
                v.lang.toLowerCase().includes('km') || 
                v.name.toLowerCase().includes('khmer')
            );

            const asianVoices = voices.filter(v => 
                v.lang.toLowerCase().includes('th') ||
                v.lang.toLowerCase().includes('vi') ||
                v.lang.toLowerCase().includes('zh') ||
                v.lang.toLowerCase().includes('ja')
            );

            const englishVoices = voices.filter(v => v.lang.toLowerCase().includes('en'));

            // Find best voice
            bestVoice = khmerVoices[0] || asianVoices[0] || englishVoices[0] || voices[0];

            // Update status
            let statusHtml = '';
            if (khmerVoices.length > 0) {
                statusHtml = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>✅ ${khmerVoices.length} Khmer voice(s) found!</strong><br>
                        <small>Perfect! You have native Khmer support.</small>
                    </div>
                `;
            } else if (asianVoices.length > 0) {
                statusHtml = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>⚠️ No Khmer voices, but ${asianVoices.length} compatible Asian voice(s)</strong><br>
                        <small>Good phonetic compatibility available.</small>
                    </div>
                `;
            } else {
                statusHtml = `
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle me-2"></i>
                        <strong>❌ No Khmer or compatible voices found</strong><br>
                        <small>Install Khmer language pack for better results.</small>
                    </div>
                `;
            }

            document.getElementById('voice-status').innerHTML = statusHtml;

            // Update best voice display
            if (bestVoice) {
                const voiceType = bestVoice.lang.includes('km') ? 'Native Khmer' :
                                bestVoice.lang.includes('th') ? 'Thai (Compatible)' :
                                bestVoice.lang.includes('vi') ? 'Vietnamese (Compatible)' :
                                bestVoice.lang.includes('en') ? 'English (Phonetic)' : 'Other';

                document.getElementById('best-voice').innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${bestVoice.name}</strong><br>
                            <small class="text-muted">${bestVoice.lang} (${voiceType})</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="testVoice(bestVoice)">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                `;
            }

            // Update voice list
            updateVoiceList();
        }

        function updateVoiceList() {
            const voiceList = document.getElementById('voice-list');
            let html = '';

            voices.forEach((voice, index) => {
                const isKhmer = voice.lang.toLowerCase().includes('km') || voice.name.toLowerCase().includes('khmer');
                const isAsian = voice.lang.toLowerCase().includes('th') || voice.lang.toLowerCase().includes('vi') || voice.lang.toLowerCase().includes('zh');
                const isEnglish = voice.lang.toLowerCase().includes('en');

                let badgeClass = 'secondary';
                let badgeText = 'Other';

                if (isKhmer) {
                    badgeClass = 'success';
                    badgeText = 'Khmer';
                } else if (isAsian) {
                    badgeClass = 'warning';
                    badgeText = 'Asian';
                } else if (isEnglish) {
                    badgeClass = 'info';
                    badgeText = 'English';
                }

                html += `
                    <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                        <div>
                            <strong class="small">${voice.name}</strong>
                            <span class="badge bg-${badgeClass} ms-2">${badgeText}</span><br>
                            <small class="text-muted">${voice.lang}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="testVoiceByIndex(${index})">
                            <i class="fas fa-play"></i>
                        </button>
                    </div>
                `;
            });

            voiceList.innerHTML = html;
        }

        function testVoice(voice) {
            const text = document.getElementById('test-text').value;
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.voice = voice;
            utterance.rate = parseFloat(document.getElementById('speech-rate').value);
            utterance.pitch = parseFloat(document.getElementById('speech-pitch').value);
            speechSynthesis.speak(utterance);
        }

        function testVoiceByIndex(index) {
            testVoice(voices[index]);
        }

        function testKhmerVoice() {
            if (bestVoice) {
                testVoice(bestVoice);
                showTestResult('success', `Testing with: ${bestVoice.name} (${bestVoice.lang})`);
            } else {
                showTestResult('danger', 'No suitable voice found for testing');
            }
        }

        function testPhoneticVoice() {
            const khmerText = document.getElementById('test-text').value;
            // Simple phonetic conversion
            const phoneticText = khmerText
                .replace(/បានទទួល/g, 'baan tot-tool')
                .replace(/ដុល្លារ/g, 'dol-laa')
                .replace(/អរគុណ/g, 'aw-koon')
                .replace(/សម្រាប់/g, 'som-rahp')
                .replace(/ការទិញ/g, 'kaa tinh')
                .replace(/២៥/g, 'pee prahm')
                .replace(/៥០/g, 'prahm sohn');

            const utterance = new SpeechSynthesisUtterance(phoneticText);
            if (bestVoice) utterance.voice = bestVoice;
            utterance.rate = parseFloat(document.getElementById('speech-rate').value);
            utterance.pitch = parseFloat(document.getElementById('speech-pitch').value);
            speechSynthesis.speak(utterance);

            showTestResult('info', `Testing phonetic: "${phoneticText}"`);
        }

        function testOptimizedVoice() {
            testKhmerVoice();
        }

        function testAllVoices() {
            showTestResult('info', 'Testing all voices... This may take a while.');
            
            voices.forEach((voice, index) => {
                setTimeout(() => {
                    testVoice(voice);
                }, index * 3000); // 3 second delay between each voice
            });
        }

        function showTestResult(type, message) {
            const resultsDiv = document.getElementById('test-results');
            resultsDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            setTimeout(() => {
                resultsDiv.innerHTML = '';
            }, 5000);
        }

        function openWindowsSettings() {
            // This won't work in browser, but we can show instructions
            alert('Please manually open Windows Settings:\n\n1. Press Win + I\n2. Go to Time & Language\n3. Click Language & region\n4. Add Khmer language');
        }

        function openChromeStore() {
            window.open('https://chrome.google.com/webstore/search/text%20to%20speech', '_blank');
        }

        // Update range displays
        document.getElementById('speech-rate').addEventListener('input', function() {
            document.getElementById('rate-value').textContent = this.value;
        });

        document.getElementById('speech-pitch').addEventListener('input', function() {
            document.getElementById('pitch-value').textContent = this.value;
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            detectSystem();
            
            if ('speechSynthesis' in window) {
                // Load voices
                analyzeVoices();
                
                // Reload voices when they change
                speechSynthesis.onvoiceschanged = analyzeVoices;
            } else {
                document.getElementById('voice-status').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle me-2"></i>
                        <strong>Speech synthesis not supported</strong><br>
                        <small>Your browser doesn't support text-to-speech.</small>
                    </div>
                `;
            }
        });
    </script>
</body>
</html>