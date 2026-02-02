# Enhanced Khmer Voice AI Features

## 🎤 Advanced Voice Capabilities

### 1. **Multi-Tier Voice System**
- **Tier 1**: High-quality AI-generated audio (ElevenLabs API)
- **Tier 2**: Enhanced browser TTS with phonetic conversion
- **Tier 3**: Standard browser TTS fallback

### 2. **Improved Khmer Pronunciation**
- **Phonetic Mapping**: Khmer script → IPA phonetics
- **Number Conversion**: ១២៣ → "muəy pii bəy"
- **Enhanced Text**: "បានទទួល" → "baan tɔtuəl"

### 3. **Smart Voice Selection**
- Prioritizes Khmer/Cambodian voices
- Falls back to Thai/Vietnamese (similar phonetics)
- Optimized speech rate and pitch for clarity

## 🔧 Technical Implementation

### Backend Enhancements:
```php
// New endpoints
POST /voice/generate-audio    // High-quality audio generation
POST /voice/synthesize-khmer  // Enhanced text processing

// Features
- ElevenLabs API integration
- Advanced phonetic mapping
- Audio file storage and serving
```

### Frontend Improvements:
```javascript
// Enhanced voice functions
speakKhmerTotal()           // Multi-tier voice system
playAudioFile()            // High-quality audio playback
playEnhancedKhmerTTS()     // Improved browser TTS
showVoiceNotification()    // User-friendly feedback
```

## 📱 User Experience

### Voice Button Behavior:
1. **Click "Speak Khmer"** → Attempts high-quality audio
2. **If unavailable** → Uses enhanced browser TTS
3. **Shows notification** → Displays Khmer + phonetic text
4. **Auto-cleanup** → Notification disappears after 5s

### Phonetic Examples:
- **បានទទួល ២៥.៥០ ដុល្លារ**
- **Phonetic**: "baan tɔtuəl pii pram pram dol laa"
- **Meaning**: "Received 25.50 dollars"

## ⚙️ Configuration Options

### ElevenLabs Setup (Optional):
1. Get free API key: https://elevenlabs.io/
2. Add to `.env`: `ELEVENLABS_API_KEY=your_key_here`
3. Restart server for high-quality voices

### Voice Preferences:
```javascript
// Voice selection priority
1. Khmer native voices (km-*)
2. Cambodian voices
3. Thai voices (similar phonetics)
4. Vietnamese voices
5. Female voices (generally clearer)
6. Default system voice
```

## 🧪 Testing Features

### Voice Test Page (`/voice-test`):
- **Generate Khmer Text**: Creates phonetic text
- **Browser TTS**: Tests standard speech synthesis
- **Generate Audio**: Creates high-quality audio file
- **Telegram Test**: Sends voice message to bot

### Available Voices Display:
- Shows all system voices
- Highlights Khmer-compatible voices
- Provides voice selection insights

## 🎯 Enhanced Khmer Phrases

### Complete Vocabulary:
```
Numbers: ០១២៣៤៥៦៧៨៩ → soon muəy pii bəy buən pram...
Greetings: សួស្តី → suəs dəy (Hello)
Thanks: អរគុណ → ɔɔ kun (Thank you)
Received: បានទទួល → baan tɔtuəl
Currency: ដុល្លារ → dol laa (Dollars)
Total: សរុប → sɑ rop
All: ទាំងអស់ → teaŋ ɑh
```

## 🚀 Performance Features

### Smart Fallbacks:
- **Audio Generation Fails** → Browser TTS
- **No Khmer Voice** → Phonetic pronunciation
- **TTS Unavailable** → Text display only

### Caching:
- Generated audio files stored locally
- Reuses audio for same amounts
- Automatic cleanup of old files

## 🔊 Audio Quality Comparison

| Method | Quality | Speed | Offline | Cost |
|--------|---------|-------|---------|------|
| ElevenLabs | ⭐⭐⭐⭐⭐ | Medium | No | Free tier |
| Browser TTS | ⭐⭐⭐ | Fast | Yes | Free |
| Phonetic TTS | ⭐⭐⭐⭐ | Fast | Yes | Free |

## 📋 Troubleshooting

### Common Issues:

**No Audio Output:**
- Check browser audio permissions
- Verify speakers/headphones
- Try different browsers (Chrome recommended)

**Poor Pronunciation:**
- ElevenLabs API provides best quality
- Phonetic fallback improves standard TTS
- Consider installing Khmer language pack

**API Errors:**
- Check ElevenLabs API key validity
- Verify internet connection
- Monitor API usage limits

### Browser Compatibility:
- **Chrome/Edge**: Full support + best voices
- **Firefox**: Good support, limited voices
- **Safari**: Basic support
- **Mobile**: Varies by device

## How to Use

### In POS Interface:
1. Complete a sale normally
2. In the receipt modal, you'll see three new buttons:
   - **"Speak Khmer"**: Plays Khmer audio of the total
   - **"Send Telegram"**: Sends standard text receipt
   - **"Voice Telegram"**: Sends receipt with Khmer voice message

### Testing:
- Visit `/voice-test` to test voice functionality
- Adjust amount and test different features
- Check browser console for voice availability

## Configuration

### Environment Variables (.env):
```
TELEGRAM_BOT_TOKEN=your_bot_token_here
TELEGRAM_CHAT_ID=your_chat_id_here
```

### Browser Requirements:
- **Chrome/Edge**: Full support for Web Speech API
- **Firefox**: Limited voice selection
- **Safari**: Basic support
- **Mobile**: Varies by device and browser

## Technical Details

### Voice Controller (`VoiceController.php`):
- `synthesizeKhmer()`: Generates Khmer text from English
- `sendVoiceTelegram()`: Sends enhanced Telegram messages
- `numberToKhmer()`: Converts digits to Khmer numerals

### Frontend Integration:
- Web Speech API for browser-based TTS
- Automatic voice detection (prefers Khmer voices)
- Fallback to default voice with Khmer language code
- Error handling for unsupported browsers

### Khmer Text Examples:
- **Greeting**: "សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។"
- **Total**: "សរុបទាំងអស់ ២៥.៥០ ដុល្លារ។"
- **Thanks**: "អរគុណសម្រាប់ការទិញ!"

## Troubleshooting

### No Voice Output:
1. Check browser permissions for audio
2. Ensure speakers/headphones are connected
3. Try different browsers (Chrome recommended)
4. Check browser console for errors

### Telegram Not Working:
1. Verify bot token in .env file
2. Check chat ID is correct
3. Ensure bot has permission to send messages
4. Test with `/voice-test` page first

### Voice Quality Issues:
1. Install additional language packs on your OS
2. Use Chrome for best Khmer voice support
3. Adjust speech rate/pitch in code if needed

## Future Enhancements

### Possible Improvements:
- Integration with Google Cloud Text-to-Speech for better Khmer voices
- Audio file generation and storage
- Voice message attachments to Telegram
- Multi-language support (Thai, Vietnamese, etc.)
- Custom voice training for business-specific terms

### API Integration Options:
- **Google Cloud TTS**: Premium Khmer voices
- **Amazon Polly**: Neural voices
- **Microsoft Cognitive Services**: SSML support
- **Local TTS Engines**: Offline processing

## Support
For issues or questions about the voice AI features, check:
1. Browser console for JavaScript errors
2. Laravel logs for backend issues
3. Telegram bot logs for delivery problems
4. Test page at `/voice-test` for diagnostics