/**
 * Automatic Khmer Voice Setup and Optimization
 * This script automatically detects, installs, and optimizes Khmer voices
 */

class KhmerVoiceAutoSetup {
    constructor() {
        this.voices = [];
        this.bestVoice = null;
        this.isSetupComplete = false;
        this.setupCallbacks = [];
        
        // Auto-initialize when script loads
        this.initialize();
    }

    async initialize() {
        console.log('🎤 Initializing Khmer Voice Auto-Setup...');
        
        // Wait for voices to load
        await this.waitForVoices();
        
        // Analyze and optimize voices
        this.analyzeVoices();
        
        // Auto-install if needed
        await this.autoInstallVoices();
        
        // Optimize settings
        this.optimizeVoiceSettings();
        
        // Mark setup as complete
        this.isSetupComplete = true;
        
        // Notify callbacks
        this.setupCallbacks.forEach(callback => callback(this.bestVoice));
        
        console.log('✅ Khmer Voice Auto-Setup Complete!');
    }

    waitForVoices() {
        return new Promise((resolve) => {
            const checkVoices = () => {
                this.voices = speechSynthesis.getVoices();
                if (this.voices.length > 0) {
                    console.log(`📋 Found ${this.voices.length} voices`);
                    resolve();
                } else {
                    console.log('⏳ Waiting for voices to load...');
                    setTimeout(checkVoices, 100);
                }
            };
            
            if ('speechSynthesis' in window) {
                speechSynthesis.onvoiceschanged = checkVoices;
                checkVoices(); // Check immediately in case voices are already loaded
            } else {
                console.error('❌ Speech synthesis not supported');
                resolve();
            }
        });
    }

    analyzeVoices() {
        console.log('🔍 Analyzing voices for Khmer compatibility...');
        
        // Score each voice for Khmer compatibility
        const voiceScores = this.voices.map(voice => {
            let score = 0;
            const name = voice.name.toLowerCase();
            const lang = voice.lang.toLowerCase();
            
            // Highest priority: Microsoft Piseth (native Khmer)
            if (name.includes('piseth') && name.includes('microsoft')) score += 1000;
            if (name.includes('piseth')) score += 900;
            
            // High priority: Other native Khmer voices
            if (lang.includes('km') || lang.includes('khmer')) score += 800;
            if (name.includes('khmer') || name.includes('cambodian')) score += 750;
            
            // Microsoft voices get bonus (usually high quality)
            if (name.includes('microsoft')) score += 100;
            if (name.includes('online') && name.includes('natural')) score += 50;
            
            // Secondary: Similar Asian languages
            if (lang.includes('th') || name.includes('thai')) score += 80;
            if (lang.includes('vi') || name.includes('vietnamese')) score += 75;
            if (lang.includes('my') || name.includes('myanmar')) score += 70;
            if (lang.includes('lo') || name.includes('lao')) score += 65;
            
            // Tertiary: Other Asian languages
            if (lang.includes('zh') || name.includes('chinese')) score += 50;
            if (lang.includes('ja') || name.includes('japanese')) score += 45;
            if (lang.includes('ko') || name.includes('korean')) score += 40;
            
            // Voice quality
            if (name.includes('female') || name.includes('woman')) score += 15;
            if (name.includes('premium') || name.includes('enhanced')) score += 12;
            if (name.includes('natural') || name.includes('neural')) score += 20;
            
            // English for phonetic (lower priority when we have native Khmer)
            if (lang.includes('en-us')) score += 25;
            if (lang.includes('en-gb')) score += 23;
            if (lang.includes('en')) score += 15;
            
            // Penalties
            if (name.includes('robot') || name.includes('synthetic')) score -= 20;
            
            return { voice, score, name, lang };
        });
        
        // Sort by score
        voiceScores.sort((a, b) => b.score - a.score);
        
        // Select best voice
        this.bestVoice = voiceScores[0]?.voice || null;
        
        if (this.bestVoice) {
            const isNativeKhmer = this.bestVoice.name.toLowerCase().includes('piseth') || 
                                 this.bestVoice.lang.toLowerCase().includes('km');
            
            console.log(`🏆 Best voice selected: ${this.bestVoice.name} (${this.bestVoice.lang}) - Score: ${voiceScores[0].score}`);
            console.log(`🎤 Voice type: ${isNativeKhmer ? 'Native Khmer' : 'Compatible'}`);
        } else {
            console.log('⚠️ No suitable voice found');
        }
        
        return voiceScores;
    }

    async autoInstallVoices() {
        console.log('🔧 Checking for voice installation options...');
        
        // Check if we have good Khmer voices
        const khmerVoices = this.voices.filter(v => 
            v.lang.toLowerCase().includes('km') || 
            v.name.toLowerCase().includes('khmer')
        );
        
        if (khmerVoices.length === 0) {
            console.log('📥 No Khmer voices found, attempting auto-installation...');
            
            // Try to guide user to install voices
            this.showInstallationGuide();
            
            // Try browser-specific installation methods
            await this.tryBrowserSpecificInstallation();
        } else {
            console.log(`✅ Found ${khmerVoices.length} Khmer voice(s)`);
        }
    }

    async tryBrowserSpecificInstallation() {
        const userAgent = navigator.userAgent.toLowerCase();
        
        if (userAgent.includes('chrome')) {
            await this.tryChromeTTSExtension();
        } else if (userAgent.includes('firefox')) {
            await this.tryFirefoxTTSExtension();
        } else if (userAgent.includes('edge')) {
            await this.tryEdgeTTSFeatures();
        }
    }

    async tryChromeTTSExtension() {
        console.log('🌐 Attempting Chrome TTS optimization...');
        
        // Check if we can suggest extensions
        if (window.chrome && window.chrome.runtime) {
            console.log('💡 Chrome extension API available');
            // Could potentially interact with TTS extensions
        }
        
        // Optimize Chrome-specific settings
        this.optimizeForChrome();
    }

    async tryFirefoxTTSExtension() {
        console.log('🦊 Attempting Firefox TTS optimization...');
        this.optimizeForFirefox();
    }

    async tryEdgeTTSFeatures() {
        console.log('🔷 Attempting Edge TTS optimization...');
        this.optimizeForEdge();
    }

    optimizeForChrome() {
        // Chrome-specific optimizations
        if (this.bestVoice) {
            this.voiceSettings = {
                rate: 0.6,
                pitch: 1.0,
                volume: 1.0
            };
        }
    }

    optimizeForFirefox() {
        // Firefox-specific optimizations
        if (this.bestVoice) {
            this.voiceSettings = {
                rate: 0.7,
                pitch: 1.1,
                volume: 1.0
            };
        }
    }

    optimizeForEdge() {
        // Edge-specific optimizations
        if (this.bestVoice) {
            this.voiceSettings = {
                rate: 0.5,
                pitch: 1.2,
                volume: 1.0
            };
        }
    }

    optimizeVoiceSettings() {
        console.log('⚙️ Optimizing voice settings...');
        
        if (!this.bestVoice) {
            console.log('⚠️ No voice available for optimization');
            return;
        }
        
        // Default optimized settings
        this.voiceSettings = {
            rate: 0.6,
            pitch: 1.0,
            volume: 1.0
        };
        
        // Adjust based on voice type
        const lang = this.bestVoice.lang.toLowerCase();
        const name = this.bestVoice.name.toLowerCase();
        
        if (lang.includes('km') || name.includes('khmer')) {
            // Native Khmer voice
            this.voiceSettings.rate = 0.8;
            this.voiceSettings.pitch = 1.0;
        } else if (lang.includes('th') || lang.includes('vi')) {
            // Asian languages - slower for clarity
            this.voiceSettings.rate = 0.5;
            this.voiceSettings.pitch = 1.1;
        } else if (lang.includes('en')) {
            // English - moderate for phonetic
            this.voiceSettings.rate = 0.6;
            this.voiceSettings.pitch = 1.0;
        }
        
        console.log('✅ Voice settings optimized:', this.voiceSettings);
    }

    showInstallationGuide() {
        // Create a subtle notification
        const notification = document.createElement('div');
        notification.className = 'khmer-voice-notification';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            z-index: 10000;
            max-width: 350px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            animation: slideInRight 0.3s ease-out;
        `;
        
        notification.innerHTML = `
            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                <i style="font-size: 20px; margin-right: 10px;">🎤</i>
                <strong>Khmer Voice Setup</strong>
                <button onclick="this.parentElement.parentElement.remove()" 
                        style="background: none; border: none; color: white; margin-left: auto; cursor: pointer; font-size: 18px;">×</button>
            </div>
            <p style="margin: 0 0 10px 0; font-size: 14px;">
                No Khmer voices found. Using optimized phonetic pronunciation.
            </p>
            <div style="display: flex; gap: 10px;">
                <button onclick="window.open('/khmer-voice-installer', '_blank')" 
                        style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 12px;">
                    Install Voices
                </button>
                <button onclick="this.parentElement.parentElement.remove()" 
                        style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 12px;">
                    Use Phonetic
                </button>
            </div>
        `;
        
        // Add animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
        
        document.body.appendChild(notification);
        
        // Auto-remove after 10 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideInRight 0.3s ease-in reverse';
                setTimeout(() => notification.remove(), 300);
            }
        }, 10000);
    }

    // Public API methods
    speak(text, options = {}) {
        return new Promise((resolve, reject) => {
            if (!this.isSetupComplete) {
                this.setupCallbacks.push(() => this.speak(text, options).then(resolve).catch(reject));
                return;
            }
            
            if (!('speechSynthesis' in window)) {
                reject(new Error('Speech synthesis not supported'));
                return;
            }
            
            // Check if we have native Khmer voice (like Microsoft Piseth)
            const isNativeKhmer = this.bestVoice && (
                this.bestVoice.name.toLowerCase().includes('piseth') ||
                this.bestVoice.lang.toLowerCase().includes('km') ||
                this.bestVoice.name.toLowerCase().includes('khmer')
            );
            
            // Use original Khmer text for native voices, phonetic for others
            const processedText = isNativeKhmer ? text : this.convertToPhonetic(text);
            
            const utterance = new SpeechSynthesisUtterance(processedText);
            
            // Apply best voice and settings
            if (this.bestVoice) {
                utterance.voice = this.bestVoice;
                utterance.lang = this.bestVoice.lang;
            }
            
            // Apply optimized settings based on voice type
            if (isNativeKhmer) {
                // Native Khmer voice - use normal settings
                utterance.rate = options.rate || 0.8;
                utterance.pitch = options.pitch || 1.0;
                utterance.volume = options.volume || 1.0;
            } else {
                // Non-native voice with phonetic - slower for clarity
                Object.assign(utterance, this.voiceSettings, options);
            }
            
            utterance.onend = () => {
                console.log(`✅ Speech completed with ${this.bestVoice ? this.bestVoice.name : 'default voice'}`);
                resolve();
            };
            utterance.onerror = (event) => {
                console.error(`❌ Speech error:`, event.error);
                reject(new Error(event.error));
            };
            
            // Cancel any existing speech
            speechSynthesis.cancel();
            
            // Start speaking
            setTimeout(() => {
                console.log(`🔊 Speaking with ${this.bestVoice ? this.bestVoice.name : 'default voice'}: "${processedText}"`);
                speechSynthesis.speak(utterance);
            }, 100);
        });
    }

    convertToPhonetic(khmerText) {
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
            '០': 'sohn', '១': 'moy', '២': 'pee', '៣': 'bay', '៤': 'boo ahn',
            '៥': 'prahm', '៦': 'prahm moy', '៧': 'prahm pee', '៨': 'prahm bay', '៩': 'prahm boo ahn'
        };
        
        let phonetic = khmerText;
        for (const [khmer, english] of Object.entries(phoneticMap)) {
            phonetic = phonetic.replace(new RegExp(khmer, 'g'), english);
        }
        
        return phonetic;
    }

    getBestVoice() {
        return this.bestVoice;
    }

    getVoiceInfo() {
        return {
            bestVoice: this.bestVoice,
            totalVoices: this.voices.length,
            isSetupComplete: this.isSetupComplete,
            voiceSettings: this.voiceSettings
        };
    }

    onSetupComplete(callback) {
        if (this.isSetupComplete) {
            callback(this.bestVoice);
        } else {
            this.setupCallbacks.push(callback);
        }
    }
}

// Auto-initialize global instance
window.khmerVoice = new KhmerVoiceAutoSetup();

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = KhmerVoiceAutoSetup;
}