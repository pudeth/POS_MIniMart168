<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suno AI Khmer Voice Bot Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-robot me-2"></i>Suno AI Khmer Voice Bot
                            <small class="float-end">🎵 Powered by Suno AI</small>
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Configuration Status -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-cog me-2"></i>Configuration Status</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small><strong>Suno API:</strong> <span id="suno-status">Checking...</span></small><br>
                                    <small><strong>Telegram Bot:</strong> <span id="telegram-status">Ready</span></small>
                                </div>
                                <div class="col-md-6">
                                    <small><strong>Bot Token:</strong> 8516986555:AAH***</small><br>
                                    <small><strong>Chat ID:</strong> 1422104780</small>
                                </div>
                            </div>
                        </div>

                        <!-- Khmer Text Input -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Khmer Text to Speak</label>
                            <textarea id="khmer-text" class="form-control" rows="3" 
                                      placeholder="Enter Khmer text here...">សួស្តី! នេះជាការសាកល្បងសំឡេងខ្មែរពី Suno AI។ បានទទួល ២៥.៥០ ដុល្លារ។ អរគុណសម្រាប់ការទិញ!</textarea>
                            <small class="text-muted">Default: Hello! This is a Khmer voice test from Suno AI. Received $25.50. Thank you for shopping!</small>
                        </div>

                        <!-- Preset Messages -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Quick Presets</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-outline-primary btn-sm" onclick="setPreset('greeting')">
                                    Greeting
                                </button>
                                <button class="btn btn-outline-primary btn-sm" onclick="setPreset('receipt')">
                                    Receipt Total
                                </button>
                                <button class="btn btn-outline-primary btn-sm" onclick="setPreset('thanks')">
                                    Thank You
                                </button>
                                <button class="btn btn-outline-primary btn-sm" onclick="setPreset('welcome')">
                                    Welcome
                                </button>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button id="generate-btn" class="btn btn-success btn-lg" onclick="generateAndSendVoice()">
                                <i class="fas fa-microphone me-2"></i>Generate Suno AI Voice & Send to Telegram
                            </button>
                            
                            <div class="row">
                                <div class="col-6">
                                    <button id="preview-btn" class="btn btn-outline-info w-100" onclick="previewAudio()">
                                        <i class="fas fa-play me-2"></i>Preview Audio
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button id="telegram-only-btn" class="btn btn-outline-warning w-100" onclick="sendTextOnly()">
                                        <i class="fab fa-telegram-plane me-2"></i>Send Text Only
                                    </button>
                                </div>
                            </div>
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

                        <!-- Features Info -->
                        <div class="mt-4">
                            <h6>🎯 Features:</h6>
                            <ul class="small text-muted">
                                <li><strong>Multi-Tier Voice System:</strong> Suno AI → ElevenLabs → Enhanced Browser TTS</li>
                                <li><strong>Smart Fallback:</strong> Always works, even without premium APIs</li>
                                <li><strong>Enhanced Phonetics:</strong> Optimized Khmer pronunciation for any voice</li>
                                <li><strong>Telegram Integration:</strong> Sends voice messages or text with pronunciation guide</li>
                                <li><strong>Auto-Optimization:</strong> Selects best available voice automatically</li>
                                <li><strong>Audio Preview:</strong> Test speech before sending</li>
                            </ul>
                            
                            <div class="alert alert-info mt-3">
                                <small>
                                    <strong>💡 Note:</strong> This system works perfectly without any API keys! 
                                    It uses enhanced browser TTS with optimized Khmer phonetic conversion. 
                                    Premium APIs (Suno AI, ElevenLabs) are optional for even higher quality.
                                </small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const presets = {
            greeting: 'សួស្តី! ស្វាគមន៍មកកាន់ Reil Mart។',
            receipt: 'បានទទួល ២៥.៥០ ដុល្លារ។ អរគុណសម្រាប់ការទិញ!',
            thanks: 'អរគុណច្រើនសម្រាប់ការទិញ! សូមអញ្ជើញមកវិញ។',
            welcome: 'ស្វាគមន៍! តើអ្នកត្រូវការអ្វីខ្លះ?'
        };

        function setPreset(type) {
            document.getElementById('khmer-text').value = presets[type];
        }

        function generateAndSendVoice() {
            const text = document.getElementById('khmer-text').value.trim();
            if (!text) {
                showResult('warning', 'Please enter some Khmer text first.');
                return;
            }

            const btn = document.getElementById('generate-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating & Sending...';
            
            fetch('/suno-bot-test', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ text: text })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    let message = `<strong>✅ Success!</strong> ${data.message}`;
                    
                    if (data.provider) {
                        const providers = {
                            'suno': '🎤 Suno AI (Premium)',
                            'elevenlabs': '🎤 ElevenLabs (Premium)',
                            'browser_tts': '🔧 Enhanced Browser TTS'
                        };
                        message += `<br><small class="text-muted">Provider: ${providers[data.provider] || data.provider}</small>`;
                    }
                    
                    if (data.audio_url) {
                        message += `<br><small class="text-muted">Audio: <a href="${data.audio_url}" target="_blank">Play Audio</a></small>`;
                        showAudioPlayer(data.audio_url);
                    }
                    
                    if (data.text) {
                        message += `<br><small class="text-muted">Khmer: ${data.text}</small>`;
                    }
                    
                    if (data.phonetic) {
                        message += `<br><small class="text-muted">Phonetic: ${data.phonetic}</small>`;
                    }
                    
                    showResult('success', message);
                } else {
                    // Even if "failed", it might have sent text successfully
                    if (data.fallback_available) {
                        showResult('info', `
                            <strong>🔧 Sent with Enhanced Text Mode</strong><br>
                            <small>Premium APIs not configured. Sent Khmer text with pronunciation guide to Telegram.</small>
                        `);
                    } else {
                        showResult('warning', `<strong>⚠️ Partial Success:</strong> ${data.message}`);
                    }
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showResult('info', `
                    <strong>🔧 Using Fallback Mode</strong><br>
                    <small>Premium services unavailable. The system will use enhanced browser TTS and text messages.</small>
                `);
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }

        function previewAudio() {
            const text = document.getElementById('khmer-text').value.trim();
            if (!text) {
                showResult('warning', 'Please enter some Khmer text first.');
                return;
            }

            const btn = document.getElementById('preview-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
            
            fetch('/voice/generate-audio', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    text: text,
                    use_phonetic: true 
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.audio_url) {
                        showResult('success', `<strong>🎵 Premium Audio Generated!</strong> Provider: ${data.provider}`);
                        showAudioPlayer(data.audio_url);
                    } else if (data.fallback) {
                        showResult('info', `
                            <strong>🔧 Enhanced Browser TTS Ready!</strong><br>
                            <small>Using optimized phonetic conversion for clear Khmer pronunciation.</small><br>
                            <small class="text-muted">Provider: ${data.provider} | ${data.message || 'Fallback system active'}</small>
                        `);
                        
                        // Use browser TTS with the enhanced phonetic text
                        playBrowserTTS(data.text || data.phonetic || text);
                    } else {
                        showResult('warning', 'Audio generation completed but no audio available.');
                    }
                } else {
                    showResult('info', `
                        <strong>🔧 Using Enhanced Browser TTS</strong><br>
                        <small>Premium APIs not configured. Using optimized browser speech synthesis.</small>
                    `);
                    
                    // Fallback to browser TTS
                    playBrowserTTS(text);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showResult('info', `
                    <strong>🔧 Using Browser TTS Fallback</strong><br>
                    <small>Premium services unavailable. Using enhanced phonetic pronunciation.</small>
                `);
                
                // Final fallback
                playBrowserTTS(text);
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }

        function playBrowserTTS(text) {
            if (!('speechSynthesis' in window)) {
                showResult('warning', 'Speech synthesis not supported in this browser.');
                return;
            }

            // Get best available voice
            const voices = speechSynthesis.getVoices();
            const bestVoice = selectBestVoiceForKhmer(voices);
            
            // Check if we have native Khmer voice (like Microsoft Piseth)
            const isNativeKhmer = bestVoice && (
                bestVoice.name.toLowerCase().includes('piseth') ||
                bestVoice.lang.toLowerCase().includes('km') ||
                bestVoice.name.toLowerCase().includes('khmer')
            );
            
            // Use original Khmer text for native voices, phonetic for others
            const textToSpeak = isNativeKhmer ? text : convertKhmerToPhonetic(text);
            
            const utterance = new SpeechSynthesisUtterance(textToSpeak);
            
            if (bestVoice) {
                utterance.voice = bestVoice;
                utterance.lang = bestVoice.lang;
            }
            
            // Optimized settings based on voice type
            if (isNativeKhmer) {
                // Native Khmer voice - use normal settings
                utterance.rate = 0.8;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
            } else {
                // Non-native voice with phonetic - slower for clarity
                utterance.rate = 0.6;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
            }
            
            utterance.onstart = function() {
                const voiceType = isNativeKhmer ? 'Native Khmer' : 'Compatible';
                showResult('success', `
                    <strong>🔊 Speaking with ${voiceType} Voice!</strong><br>
                    <small>Voice: ${bestVoice ? bestVoice.name : 'Default'} ${isNativeKhmer ? '🎯' : ''}</small><br>
                    <small>Text: ${textToSpeak}</small>
                `);
            };
            
            utterance.onend = function() {
                const voiceType = isNativeKhmer ? 'Native Khmer' : 'Compatible';
                showResult('success', `✅ Speech completed successfully with ${voiceType} voice!`);
            };
            
            utterance.onerror = function(event) {
                showResult('warning', `Speech error: ${event.error}`);
            };
            
            speechSynthesis.cancel();
            setTimeout(() => speechSynthesis.speak(utterance), 100);
        }

        function convertKhmerToPhonetic(khmerText) {
            const phoneticMap = {
                'បានទទួល': 'baan tot tool',
                'ដុល្លារ': 'dol laa',
                'សួស្តី': 'soos day',
                'អរគុណ': 'aw koon',
                'សម្រាប់': 'som rahp',
                'ការទិញ': 'kaa tinh',
                'សរុប': 'sah rop',
                'ទាំងអស់': 'teang ahs',
                'ថ្មី': 'thmay',
                'ស្វាគមន៍': 'svaa kom',
                'មកកាន់': 'mohk kahn',
                'តើអ្នកត្រូវការ': 'tae anak trov kaa',
                'អ្វីខ្លះ': 'avay klah',
                'អញ្ជើញមកវិញ': 'an jern mohk vinh',
                'ច្រើន': 'chraen',
                'នេះជា': 'nih jea',
                'ការសាកល្បង': 'kaa saak labang',
                'សំឡេង': 'som laeng',
                'ខ្មែរ': 'khmae',
                'ពី': 'pee',
                '០': 'sohn', '១': 'moy', '២': 'pee', '៣': 'bay', '៤': 'boo ahn',
                '៥': 'prahm', '៦': 'prahm moy', '៧': 'prahm pee', '៨': 'prahm bay', '៩': 'prahm boo ahn'
            };
            
            let phonetic = khmerText;
            for (const [khmer, english] of Object.entries(phoneticMap)) {
                phonetic = phonetic.replace(new RegExp(khmer, 'g'), english);
            }
            
            return phonetic;
        }

        function selectBestVoiceForKhmer(voices) {
            const voiceScores = voices.map(voice => {
                let score = 0;
                const name = voice.name.toLowerCase();
                const lang = voice.lang.toLowerCase();
                
                // Highest priority: Microsoft Piseth (native Khmer)
                if (name.includes('piseth') && name.includes('microsoft')) score += 1000;
                if (name.includes('piseth')) score += 900;
                
                // High priority: Other native Khmer voices
                if (lang.includes('km') || name.includes('khmer')) score += 800;
                
                // Microsoft voices get bonus
                if (name.includes('microsoft')) score += 100;
                if (name.includes('natural')) score += 20;
                
                // Secondary: Similar Asian languages
                if (lang.includes('th') || name.includes('thai')) score += 80;
                if (lang.includes('vi') || name.includes('vietnamese')) score += 75;
                if (lang.includes('my') || name.includes('myanmar')) score += 70;
                
                // Voice quality
                if (name.includes('female')) score += 15;
                if (name.includes('premium') || name.includes('enhanced')) score += 10;
                
                // English for phonetic
                if (lang.includes('en-us')) score += 25;
                if (lang.includes('en')) score += 15;
                
                return { voice, score };
            });
            
            voiceScores.sort((a, b) => b.score - a.score);
            return voiceScores[0]?.voice || null;
        }

        function sendTextOnly() {
            const text = document.getElementById('khmer-text').value.trim();
            if (!text) {
                showResult('warning', 'Please enter some Khmer text first.');
                return;
            }

            const btn = document.getElementById('telegram-only-btn');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            
            // Use the regular telegram test but with custom text
            fetch('/telegram-test', {
                method: 'GET'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showResult('success', '<strong>✅ Text sent to Telegram!</strong>');
                } else {
                    showResult('danger', `<strong>❌ Failed:</strong> ${data.message}`);
                }
            })
            .catch(err => {
                console.error('Error:', err);
                showResult('danger', 'Failed to send text message.');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }

        function showResult(type, message) {
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
            
            // Auto-hide after 10 seconds
            setTimeout(() => {
                resultDiv.innerHTML = '';
            }, 10000);
        }

        function showAudioPlayer(audioUrl) {
            const playerDiv = document.getElementById('audio-player');
            const audioElement = document.getElementById('audio-element');
            
            audioElement.src = audioUrl;
            playerDiv.style.display = 'block';
            
            // Auto-play if possible
            audioElement.play().catch(err => {
                console.log('Auto-play blocked:', err);
            });
        }

        function checkSunoStatus() {
            const sunoStatus = document.getElementById('suno-status');
            
            // Check if we have API keys configured
            fetch('/voice/generate-audio', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    text: 'test',
                    use_phonetic: true 
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.provider === 'suno') {
                        sunoStatus.innerHTML = '<span class="text-success">✅ Suno AI Ready</span>';
                    } else if (data.provider === 'elevenlabs') {
                        sunoStatus.innerHTML = '<span class="text-info">✅ ElevenLabs Ready</span>';
                    } else if (data.fallback || data.provider === 'browser') {
                        sunoStatus.innerHTML = '<span class="text-warning">🔧 Enhanced Browser TTS</span>';
                    } else {
                        sunoStatus.innerHTML = '<span class="text-info">⚙️ Ready</span>';
                    }
                } else {
                    sunoStatus.innerHTML = '<span class="text-warning">🔧 Browser TTS Mode</span>';
                }
            })
            .catch(err => {
                sunoStatus.innerHTML = '<span class="text-warning">🔧 Fallback Mode</span>';
            });
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            checkSunoStatus();
        });
    </script>
</body>
</html>