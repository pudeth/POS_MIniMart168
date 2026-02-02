/**
 * Quick Fix for Khmer Voice Issues
 * Automatically runs when page loads to fix voice problems
 */

(function() {
    'use strict';
    
    console.log('🔧 Khmer Voice Quick Fix - Starting...');
    
    // Wait for page to load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initQuickFix);
    } else {
        initQuickFix();
    }
    
    function initQuickFix() {
        console.log('🚀 Initializing Khmer Voice Quick Fix...');
        
        // Check if speech synthesis is available
        if (!('speechSynthesis' in window)) {
            console.error('❌ Speech synthesis not supported');
            showQuickNotification('error', 'Speech synthesis not supported in this browser');
            return;
        }
        
        // Wait for voices and then fix
        waitForVoicesAndFix();
    }
    
    function waitForVoicesAndFix() {
        let attempts = 0;
        const maxAttempts = 50; // 5 seconds max
        
        const checkVoices = () => {
            attempts++;
            const voices = speechSynthesis.getVoices();
            
            if (voices.length > 0) {
                console.log(`✅ Found ${voices.length} voices after ${attempts} attempts`);
                applyQuickFix(voices);
            } else if (attempts < maxAttempts) {
                setTimeout(checkVoices, 100);
            } else {
                console.warn('⚠️ No voices found after maximum attempts');
                showQuickNotification('warning', 'No voices available. Please refresh the page.');
            }
        };
        
        // Set up voice change listener
        speechSynthesis.onvoiceschanged = checkVoices;
        
        // Start checking immediately
        checkVoices();
    }
    
    function applyQuickFix(voices) {
        console.log('🔧 Applying Khmer voice quick fix...');
        
        // Find best voice for Khmer
        const bestVoice = findBestKhmerVoice(voices);
        
        if (bestVoice) {
            console.log(`🎤 Best voice: ${bestVoice.name} (${bestVoice.lang})`);
            
            // Store globally for easy access
            window.khmerQuickFix = {
                bestVoice: bestVoice,
                voices: voices,
                speak: createOptimizedSpeakFunction(bestVoice),
                isFixed: true
            };
            
            // Show success notification
            const voiceType = getVoiceType(bestVoice);
            showQuickNotification('success', `Khmer voice ready! Using ${voiceType} voice: ${bestVoice.name}`);
            
        } else {
            console.warn('⚠️ No suitable voice found');
            showQuickNotification('warning', 'No Khmer-compatible voices found. Install language pack for better results.');
            
            // Still create a basic function
            window.khmerQuickFix = {
                bestVoice: null,
                voices: voices,
                speak: createBasicSpeakFunction(),
                isFixed: false
            };
        }
        
        console.log('✅ Khmer Voice Quick Fix Complete!');
    }
    
    function findBestKhmerVoice(voices) {
        // Score voices for Khmer compatibility with priority for Microsoft Piseth
        const scoredVoices = voices.map(voice => {
            let score = 0;
            const name = voice.name.toLowerCase();
            const lang = voice.lang.toLowerCase();
            
            // Highest priority: Microsoft Piseth (native Khmer)
            if (name.includes('piseth') && name.includes('microsoft')) score += 1000;
            if (name.includes('piseth')) score += 900;
            
            // High priority: Other native Khmer voices
            if (lang.includes('km') || name.includes('khmer')) score += 800;
            if (name.includes('cambodian')) score += 750;
            
            // Microsoft voices get bonus (usually high quality)
            if (name.includes('microsoft')) score += 100;
            if (name.includes('online') && name.includes('natural')) score += 50;
            
            // Secondary: Similar Asian languages
            if (lang.includes('th') || name.includes('thai')) score += 80;
            if (lang.includes('vi') || name.includes('vietnamese')) score += 75;
            if (lang.includes('my') || name.includes('myanmar')) score += 70;
            
            // Voice quality indicators
            if (name.includes('female')) score += 15;
            if (name.includes('premium') || name.includes('enhanced')) score += 10;
            if (name.includes('natural')) score += 20;
            if (name.includes('neural')) score += 15;
            
            // English variants (for phonetic fallback only)
            if (lang.includes('en-us')) score += 25;
            if (lang.includes('en')) score += 15;
            
            // Penalties
            if (name.includes('robot')) score -= 20;
            
            return { voice, score };
        });
        
        // Sort by score and return best
        scoredVoices.sort((a, b) => b.score - a.score);
        
        // Log the top voice for debugging
        if (scoredVoices.length > 0) {
            console.log(`🏆 Selected voice: ${scoredVoices[0].voice.name} (Score: ${scoredVoices[0].score})`);
        }
        
        return scoredVoices[0]?.voice || null;
    }
    
    function getVoiceType(voice) {
        const lang = voice.lang.toLowerCase();
        const name = voice.name.toLowerCase();
        
        if (name.includes('piseth')) return 'Microsoft Piseth (Native Khmer)';
        if (lang.includes('km') || name.includes('khmer')) return 'Native Khmer';
        if (lang.includes('th')) return 'Thai (Compatible)';
        if (lang.includes('vi')) return 'Vietnamese (Compatible)';
        if (lang.includes('en')) return 'English (Phonetic)';
        return 'Other';
    }
    
    function createOptimizedSpeakFunction(voice) {
        return function(text, options = {}) {
            return new Promise((resolve, reject) => {
                try {
                    // Check if we have native Khmer voice (like Microsoft Piseth)
                    const isNativeKhmer = voice && (
                        voice.name.toLowerCase().includes('piseth') ||
                        voice.lang.toLowerCase().includes('km') ||
                        voice.name.toLowerCase().includes('khmer')
                    );
                    
                    // Use original Khmer text for native voices, phonetic for others
                    const textToSpeak = isNativeKhmer ? text : convertKhmerToPhonetic(text);
                    
                    const utterance = new SpeechSynthesisUtterance(textToSpeak);
                    utterance.voice = voice;
                    utterance.lang = voice.lang;
                    
                    // Optimized settings based on voice type
                    if (isNativeKhmer) {
                        // Native Khmer voice - use normal settings
                        utterance.rate = options.rate || 0.8;
                        utterance.pitch = options.pitch || 1.0;
                        utterance.volume = options.volume || 1.0;
                    } else {
                        // Non-native voice with phonetic - slower for clarity
                        utterance.rate = options.rate || 0.6;
                        utterance.pitch = options.pitch || 1.0;
                        utterance.volume = options.volume || 1.0;
                    }
                    
                    utterance.onend = () => {
                        console.log(`✅ Speech completed with ${voice.name}`);
                        resolve();
                    };
                    utterance.onerror = (event) => {
                        console.error(`❌ Speech error with ${voice.name}:`, event.error);
                        reject(new Error(event.error));
                    };
                    
                    // Cancel existing and speak
                    speechSynthesis.cancel();
                    setTimeout(() => {
                        console.log(`🔊 Speaking with ${voice.name}: "${textToSpeak}"`);
                        speechSynthesis.speak(utterance);
                    }, 100);
                    
                } catch (error) {
                    reject(error);
                }
            });
        };
    }
    
    function createBasicSpeakFunction() {
        return function(text, options = {}) {
            return new Promise((resolve, reject) => {
                try {
                    const phoneticText = convertKhmerToPhonetic(text);
                    const utterance = new SpeechSynthesisUtterance(phoneticText);
                    
                    utterance.rate = 0.6;
                    utterance.pitch = 1.0;
                    utterance.volume = 1.0;
                    
                    utterance.onend = () => resolve();
                    utterance.onerror = (event) => reject(new Error(event.error));
                    
                    speechSynthesis.cancel();
                    setTimeout(() => speechSynthesis.speak(utterance), 100);
                    
                } catch (error) {
                    reject(error);
                }
            });
        };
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
            '០': 'sohn', '១': 'moy', '២': 'pee', '៣': 'bay', '៤': 'boo ahn',
            '៥': 'prahm', '៦': 'prahm moy', '៧': 'prahm pee', '៨': 'prahm bay', '៩': 'prahm boo ahn'
        };
        
        let phonetic = khmerText;
        for (const [khmer, english] of Object.entries(phoneticMap)) {
            phonetic = phonetic.replace(new RegExp(khmer, 'g'), english);
        }
        
        return phonetic;
    }
    
    function showQuickNotification(type, message) {
        // Only show if not already shown
        if (document.querySelector('.khmer-quick-fix-notification')) {
            return;
        }
        
        const notification = document.createElement('div');
        notification.className = 'khmer-quick-fix-notification';
        
        let bgColor = '#17a2b8';
        let icon = '🔧';
        
        switch(type) {
            case 'success':
                bgColor = '#28a745';
                icon = '✅';
                break;
            case 'warning':
                bgColor = '#ffc107';
                icon = '⚠️';
                break;
            case 'error':
                bgColor = '#dc3545';
                icon = '❌';
                break;
        }
        
        notification.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${bgColor};
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 10000;
            max-width: 300px;
            font-size: 14px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            animation: slideInUp 0.3s ease-out;
        `;
        
        notification.innerHTML = `
            <div style="display: flex; align-items: center;">
                <span style="margin-right: 8px; font-size: 16px;">${icon}</span>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" 
                        style="background: none; border: none; color: white; margin-left: auto; cursor: pointer; font-size: 16px; padding: 0 0 0 8px;">×</button>
            </div>
        `;
        
        // Add animation styles
        if (!document.querySelector('#khmer-quick-fix-styles')) {
            const style = document.createElement('style');
            style.id = 'khmer-quick-fix-styles';
            style.textContent = `
                @keyframes slideInUp {
                    from { transform: translateY(100%); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(notification);
        
        // Auto-remove after 8 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideInUp 0.3s ease-in reverse';
                setTimeout(() => notification.remove(), 300);
            }
        }, 8000);
    }
    
})();