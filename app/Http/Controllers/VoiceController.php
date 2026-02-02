<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class VoiceController extends Controller
{
    public function synthesizeKhmer(Request $request)
    {
        $text = $request->input('text');
        $total = $request->input('total', 0);
        
        // Create Khmer text for the receipt total
        $khmerText = "បានទទួល " . $this->numberToKhmer($total) . " ដុល្លារ";
        
        try {
            // Get phonetic version for better pronunciation
            $phoneticText = $this->getKhmerPhonetic($khmerText);
            
            return response()->json([
                'success' => true,
                'khmer_text' => $khmerText,
                'original_text' => $text,
                'total' => $total,
                'phonetic' => $phoneticText
            ]);
        } catch (\Exception $e) {
            Log::error('Voice synthesis failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Voice synthesis failed: ' . $e->getMessage(),
                'khmer_text' => $khmerText,
                'fallback' => true
            ], 200);
        }
    }

    public function generateKhmerAudio(Request $request)
    {
        $text = $request->input('text');
        $usePhonetic = $request->input('use_phonetic', true);
        
        try {
            if ($usePhonetic) {
                $text = $this->getKhmerPhonetic($text);
            }
            
            // Try Suno AI first for best quality (if configured)
            $audioFile = $this->createAudioWithSuno($text);
            
            if ($audioFile) {
                return response()->json([
                    'success' => true,
                    'audio_url' => $audioFile,
                    'text' => $text,
                    'provider' => 'suno'
                ]);
            }
            
            // Try ElevenLabs (if configured)
            $audioFile = $this->createAudioWithElevenLabs($text);
            
            if ($audioFile) {
                return response()->json([
                    'success' => true,
                    'audio_url' => $audioFile,
                    'text' => $text,
                    'provider' => 'elevenlabs'
                ]);
            }
            
            // Always fallback to browser TTS with enhanced phonetics
            return response()->json([
                'success' => true,
                'fallback' => true,
                'text' => $text,
                'phonetic' => $this->getKhmerPhonetic($request->input('text')),
                'provider' => 'browser',
                'message' => 'Using optimized browser TTS with enhanced Khmer phonetics'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Audio generation failed: ' . $e->getMessage());
            
            // Even on error, provide browser TTS fallback
            return response()->json([
                'success' => true,
                'fallback' => true,
                'text' => $this->getKhmerPhonetic($request->input('text')),
                'phonetic' => $this->getKhmerPhonetic($request->input('text')),
                'provider' => 'browser',
                'message' => 'Using browser TTS fallback'
            ]);
        }
    }

    private function createAudioWithSuno($text)
    {
        $apiKey = env('SUNO_API_KEY');
        if (!$apiKey || empty(trim($apiKey))) {
            Log::info('Suno API key not configured, using browser TTS fallback');
            return null;
        }

        try {
            // Configure HTTP client with SSL options
            $httpOptions = [
                'verify' => false,
                'timeout' => 30, // Reduced timeout
                'connect_timeout' => 10
            ];

            // Create Suno AI audio generation request
            $response = Http::withOptions($httpOptions)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json'
            ])->post('https://api.suno.ai/v1/audio/speech', [
                'text' => $text,
                'voice' => 'khmer-female', // Suno's Khmer voice
                'model' => 'suno-tts-1',
                'response_format' => 'mp3',
                'speed' => 0.8 // Slower for clarity
            ]);

            if ($response->successful()) {
                $filename = 'suno_khmer_' . time() . '.mp3';
                $path = 'audio/' . $filename;
                
                Storage::disk('public')->put($path, $response->body());
                
                Log::info('Suno TTS audio generated: ' . $filename);
                return asset('storage/' . $path);
            }
            
            Log::info('Suno API request failed, falling back to browser TTS: ' . $response->status());
            return null;
            
        } catch (\Exception $e) {
            Log::info('Suno TTS unavailable, using browser TTS: ' . $e->getMessage());
            return null;
        }
    }

    public function sendVoiceTelegram(Request $request)
    {
        $botToken = config('services.telegram.bot_token', '8516986555:AAH3enGgrbjWPKnQRPwXRQHKVfGgqiQ2Rhw');
        $chatId = config('services.telegram.chat_id', '1422104780');
        
        $receiptData = $request->input('receipt');
        $total = $request->input('total', 0);
        
        // Create Khmer voice message text
        $khmerText = "សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។ សរុបទាំងអស់ " . $this->numberToKhmer($total) . " ដុល្លារ។ អរគុណសម្រាប់ការទិញ!";
        
        // Create receipt message
        $message = $this->formatReceiptMessage($receiptData);
        
        try {
            // Configure HTTP client with SSL options for local development
            $httpOptions = [
                'verify' => false,
                'timeout' => 30,
                'connect_timeout' => 10
            ];

            // Send text receipt first
            $textResponse = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);

            if (!$textResponse->successful()) {
                throw new \Exception('Failed to send text message: ' . $textResponse->body());
            }

            // Try to generate premium voice audio (Suno AI)
            $audioUrl = $this->createAudioWithSuno($khmerText);
            
            if ($audioUrl) {
                // Send voice message as audio file
                $voiceResponse = $this->sendTelegramVoiceMessage($botToken, $chatId, $audioUrl, $khmerText, $httpOptions);
                
                if ($voiceResponse) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Receipt and premium Suno AI voice sent successfully!',
                        'khmer_text' => $khmerText,
                        'audio_provider' => 'suno'
                    ]);
                }
            }

            // Try ElevenLabs if Suno failed
            $audioUrl = $this->createAudioWithElevenLabs($khmerText);
            
            if ($audioUrl) {
                $voiceResponse = $this->sendTelegramVoiceMessage($botToken, $chatId, $audioUrl, $khmerText, $httpOptions);
                
                if ($voiceResponse) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Receipt and ElevenLabs voice sent successfully!',
                        'khmer_text' => $khmerText,
                        'audio_provider' => 'elevenlabs'
                    ]);
                }
            }

            // Fallback: Send enhanced voice message as text with phonetic guide
            $phoneticText = $this->getKhmerPhonetic($khmerText);
            $voiceMessage = "🔊 *Khmer Voice Message:*\n\n" . $khmerText . "\n\n📝 *Pronunciation Guide:*\n" . $phoneticText;
            
            $voiceResponse = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $voiceMessage,
                'parse_mode' => 'Markdown'
            ]);

            if (!$voiceResponse->successful()) {
                throw new \Exception('Failed to send voice message: ' . $voiceResponse->body());
            }

            return response()->json([
                'success' => true,
                'message' => 'Receipt and Khmer text with pronunciation guide sent successfully!',
                'khmer_text' => $khmerText,
                'phonetic_text' => $phoneticText,
                'audio_provider' => 'text_with_phonetic'
            ]);

        } catch (\Exception $e) {
            Log::error('Telegram send failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send Telegram message: ' . $e->getMessage()
            ], 500);
        }
    }

    private function sendTelegramVoiceMessage($botToken, $chatId, $audioUrl, $caption, $httpOptions)
    {
        try {
            // Download the audio file
            $audioContent = Http::withOptions($httpOptions)->get($audioUrl);
            
            if (!$audioContent->successful()) {
                Log::error('Failed to download audio file: ' . $audioUrl);
                return false;
            }

            // Send as voice message to Telegram
            $response = Http::withOptions($httpOptions)
                ->attach('voice', $audioContent->body(), 'khmer_voice.mp3')
                ->post("https://api.telegram.org/bot{$botToken}/sendVoice", [
                    'chat_id' => $chatId,
                    'caption' => "🎤 " . $caption,
                    'parse_mode' => 'Markdown'
                ]);

            if ($response->successful()) {
                Log::info('Telegram voice message sent successfully');
                return true;
            } else {
                Log::error('Telegram voice message failed: ' . $response->body());
                return false;
            }

        } catch (\Exception $e) {
            Log::error('Telegram voice message error: ' . $e->getMessage());
            return false;
        }
    }

    private function createAudioWithElevenLabs($text)
    {
        $apiKey = env('ELEVENLABS_API_KEY');
        if (!$apiKey || empty(trim($apiKey))) {
            Log::info('ElevenLabs API key not configured, using browser TTS fallback');
            return null;
        }

        // Use a multilingual voice that can handle Khmer phonetics
        $voiceId = 'pNInz6obpgDQGcFmaJgB'; // Adam voice (multilingual)
        
        try {
            // Configure HTTP client with SSL options for local development
            $httpOptions = [
                'verify' => false, // Disable SSL verification for local development
                'timeout' => 30, // Reduced timeout
                'connect_timeout' => 10
            ];

            $response = Http::withOptions($httpOptions)->withHeaders([
                'Accept' => 'audio/mpeg',
                'Content-Type' => 'application/json',
                'xi-api-key' => $apiKey
            ])->post("https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}", [
                'text' => $text,
                'model_id' => 'eleven_multilingual_v2',
                'voice_settings' => [
                    'stability' => 0.5,
                    'similarity_boost' => 0.75,
                    'style' => 0.0,
                    'use_speaker_boost' => true
                ]
            ]);

            if ($response->successful()) {
                $filename = 'khmer_audio_' . time() . '.mp3';
                $path = 'audio/' . $filename;
                
                Storage::disk('public')->put($path, $response->body());
                
                return asset('storage/' . $path);
            }
            
            Log::info('ElevenLabs API request failed, using browser TTS: ' . $response->status());
            return null;
            
        } catch (\Exception $e) {
            Log::info('ElevenLabs TTS unavailable, using browser TTS: ' . $e->getMessage());
            return null;
        }
    }

    private function numberToKhmer($number)
    {
        $khmerNumbers = [
            '0' => '០', '1' => '១', '2' => '២', '3' => '៣', '4' => '៤',
            '5' => '៥', '6' => '៦', '7' => '៧', '8' => '៨', '9' => '៩'
        ];
        
        $numberStr = number_format($number, 2);
        $khmerNumber = '';
        
        for ($i = 0; $i < strlen($numberStr); $i++) {
            $char = $numberStr[$i];
            if (isset($khmerNumbers[$char])) {
                $khmerNumber .= $khmerNumbers[$char];
            } else {
                $khmerNumber .= $char; // Keep decimal points and commas
            }
        }
        
        return $khmerNumber;
    }

    private function getKhmerPhonetic($khmerText)
    {
        // Enhanced Khmer to phonetic pronunciation mapping with IPA-like sounds
        $phoneticMap = [
            // Numbers with proper pronunciation
            '០' => 'sohn',
            '១' => 'moy', 
            '២' => 'pee',
            '៣' => 'bay',
            '៤' => 'boo-ahn',
            '៥' => 'prahm',
            '៦' => 'prahm-moy',
            '៧' => 'prahm-pee',
            '៨' => 'prahm-bay',
            '៩' => 'prahm-boo-ahn',
            
            // Complete phrases with natural flow
            'បានទទួល' => 'baan tot-tool',
            'ដុល្លារ' => 'dol-laa',
            'សួស្តី' => 'soos-day',
            'អរគុណ' => 'aw-koon',
            'សម្រាប់' => 'som-rahp',
            'ការទិញ' => 'kaa tinh',
            'សរុប' => 'sah-rop',
            'ទាំងអស់' => 'teang ahs',
            'បញ្ជាទិញ' => 'ban-jaa tinh',
            'ថ្មី' => 'thmay',
            'ស្វាគមន៍' => 'svaa-kom',
            'មកកាន់' => 'mohk kahn',
            'តើអ្នកត្រូវការ' => 'tae anak trov kaa',
            'អ្វីខ្លះ' => 'avay klah',
            'អញ្ជើញមកវិញ' => 'an-jern mohk vinh',
            'ច្រើន' => 'chraen',
            
            // Individual syllables for better breakdown
            'បាន' => 'baan',
            'ទទួល' => 'tot-tool', 
            'ដុល' => 'dol',
            'លារ' => 'laa',
            'សួស' => 'soos',
            'តី' => 'day',
            'អរ' => 'aw',
            'គុណ' => 'koon',
            'សម' => 'som',
            'រាប់' => 'rahp',
            'ការ' => 'kaa',
            'ទិញ' => 'tinh',
            'សរុប' => 'sah-rop',
            'ទាំង' => 'teang',
            'អស់' => 'ahs',
            
            // Punctuation and formatting
            '។' => '. ',
            '!' => '! ',
            '?' => '? ',
            ',' => ', ',
            ' ' => ' '
        ];

        $phonetic = $khmerText;
        
        // First pass: Replace complete phrases and words
        foreach ($phoneticMap as $khmer => $pronunciation) {
            if (strlen($khmer) > 2) { // Multi-character phrases first
                $phonetic = str_replace($khmer, $pronunciation, $phonetic);
            }
        }
        
        // Second pass: Replace individual words
        foreach ($phoneticMap as $khmer => $pronunciation) {
            if (strlen($khmer) <= 2 && strlen($khmer) > 1) {
                $phonetic = str_replace($khmer, $pronunciation, $phonetic);
            }
        }
        
        // Third pass: Replace single characters
        foreach ($phoneticMap as $khmer => $pronunciation) {
            if (strlen($khmer) == 1) {
                $phonetic = str_replace($khmer, $pronunciation, $phonetic);
            }
        }

        // Clean up and optimize for TTS
        $phonetic = preg_replace('/\s+/', ' ', $phonetic); // Remove extra spaces
        $phonetic = str_replace('-', ' ', $phonetic); // Convert hyphens to spaces for better TTS
        $phonetic = trim($phonetic);

        return $phonetic;
    }

    private function formatReceiptMessage($receiptData)
    {
        $message = "🛍 *REIL MART RECEIPT*\n";
        $message .= "━━━━━━━━━━━━━━━━━━\n";
        
        if (isset($receiptData['items'])) {
            foreach ($receiptData['items'] as $item) {
                $message .= "{$item['name']} x{$item['quantity']} - \${$item['total']}\n";
            }
        }
        
        $message .= "━━━━━━━━━━━━━━━━━━\n";
        $message .= "*Subtotal:* \${$receiptData['subtotal']}\n";
        $message .= "*Discount:* -\${$receiptData['discount']}\n";
        $message .= "*Points Used:* -\${$receiptData['points_used']}\n";
        $message .= "*TOTAL:* \${$receiptData['total']}\n";
        $message .= "━━━━━━━━━━━━━━━━━━\n";
        $message .= "*Paid:* \${$receiptData['paid']}\n";
        $message .= "*Change:* \${$receiptData['change']}\n";
        $message .= "*Points Earned:* {$receiptData['points_earned']}\n\n";
        $message .= "_អរគុណសម្រាប់ការទិញ! Thank you for shopping!_";
        
        return $message;
    }

    public function generateVoiceMP3(Request $request)
    {
        $text = $request->input('text');
        $total = $request->input('total', 0);
        
        // Create Khmer text for the receipt
        $khmerText = "សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។ សរុបទាំងអស់ " . $this->numberToKhmer($total) . " ដុល្លារ។ អរគុណសម្រាប់ការទិញ!";
        
        try {
            // Try premium APIs first
            $audioUrl = $this->createAudioWithSuno($khmerText);
            
            if ($audioUrl) {
                return response()->json([
                    'success' => true,
                    'audio_url' => $audioUrl,
                    'khmer_text' => $khmerText,
                    'provider' => 'suno',
                    'format' => 'mp3'
                ]);
            }
            
            // Try ElevenLabs
            $audioUrl = $this->createAudioWithElevenLabs($khmerText);
            
            if ($audioUrl) {
                return response()->json([
                    'success' => true,
                    'audio_url' => $audioUrl,
                    'khmer_text' => $khmerText,
                    'provider' => 'elevenlabs',
                    'format' => 'mp3'
                ]);
            }
            
            // Fallback: Return data for browser-based audio generation
            return response()->json([
                'success' => true,
                'khmer_text' => $khmerText,
                'phonetic_text' => $this->getKhmerPhonetic($khmerText),
                'provider' => 'browser',
                'format' => 'browser_tts',
                'instructions' => 'Use browser TTS with Microsoft Piseth voice'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Voice MP3 generation failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => true,
                'khmer_text' => $khmerText,
                'phonetic_text' => $this->getKhmerPhonetic($khmerText),
                'provider' => 'browser',
                'format' => 'browser_tts',
                'message' => 'Using browser TTS fallback'
            ]);
        }
    }

    public function testSunoBot(Request $request)
    {
        $text = $request->input('text', 'សួស្តី! នេះជាការសាកល្បងសំឡេងខ្មែរពី Suno AI។');
        
        try {
            // Try to generate Suno AI audio
            $audioUrl = $this->createAudioWithSuno($text);
            
            if ($audioUrl) {
                // Send to Telegram as voice message
                $botToken = config('services.telegram.bot_token');
                $chatId = config('services.telegram.chat_id');
                
                $httpOptions = ['verify' => false, 'timeout' => 30];
                
                $success = $this->sendTelegramVoiceMessage($botToken, $chatId, $audioUrl, $text, $httpOptions);
                
                if ($success) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Suno AI Khmer voice sent to Telegram successfully!',
                        'audio_url' => $audioUrl,
                        'text' => $text,
                        'provider' => 'suno'
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Suno AI audio generated but failed to send to Telegram',
                        'audio_url' => $audioUrl,
                        'provider' => 'suno'
                    ]);
                }
            } else {
                // Fallback to enhanced text message with phonetic guide
                $phoneticText = $this->getKhmerPhonetic($text);
                $botToken = config('services.telegram.bot_token');
                $chatId = config('services.telegram.chat_id');
                
                $httpOptions = ['verify' => false, 'timeout' => 30];
                
                $message = "🧪 *Suno Bot Test (Browser TTS Mode)*\n\n";
                $message .= "🔊 *Khmer:* " . $text . "\n\n";
                $message .= "📝 *Phonetic:* " . $phoneticText . "\n\n";
                $message .= "💡 *Note:* Suno API not configured. Using enhanced browser TTS with phonetic conversion.";
                
                $response = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'Markdown'
                ]);
                
                if ($response->successful()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Suno API not configured. Enhanced text with phonetic guide sent to Telegram.',
                        'text' => $text,
                        'phonetic' => $phoneticText,
                        'provider' => 'browser_tts'
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Suno API not configured and failed to send test message to Telegram.'
                    ]);
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Suno bot test failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Suno bot test failed: ' . $e->getMessage(),
                'fallback_available' => true
            ]);
        }
    }

    public function testTelegram()
    {
        $botToken = config('services.telegram.bot_token', '8516986555:AAH3enGgrbjWPKnQRPwXRQHKVfGgqiQ2Rhw');
        $chatId = config('services.telegram.chat_id', '1422104780');
        
        try {
            // Configure HTTP client with SSL options for local development
            $httpOptions = [
                'verify' => false, // Disable SSL verification for local development
                'timeout' => 30,
                'connect_timeout' => 10
            ];

            $testMessage = "🧪 *Telegram Test Message*\n\nThis is a test from your POS system!\n\nTime: " . now()->format('Y-m-d H:i:s');

            $response = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $testMessage,
                'parse_mode' => 'Markdown'
            ]);

            if ($response->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test message sent successfully!',
                    'response' => $response->json()
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send test message',
                    'error' => $response->body()
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Telegram test failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Telegram test failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function sendReceiptWithVoiceMP3(Request $request)
    {
        $botToken = config('services.telegram.bot_token', '8516986555:AAH3enGgrbjWPKnQRPwXRQHKVfGgqiQ2Rhw');
        $chatId = config('services.telegram.chat_id', '1422104780');
        
        $receiptData = $request->input('receipt');
        $total = $request->input('total', 0);
        $audioData = $request->input('audio_data'); // Base64 encoded audio
        
        // Create Khmer voice message text
        $khmerText = "សួស្តី! បានទទួលការបញ្ជាទិញថ្មី។ សរុបទាំងអស់ " . $this->numberToKhmer($total) . " ដុល្លារ។ អរគុណសម្រាប់ការទិញ!";
        
        // Create receipt message
        $message = $this->formatReceiptMessage($receiptData);
        
        try {
            // Configure HTTP client
            $httpOptions = [
                'verify' => false,
                'timeout' => 30,
                'connect_timeout' => 10
            ];

            // Send text receipt first
            $textResponse = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);

            if (!$textResponse->successful()) {
                throw new \Exception('Failed to send text message: ' . $textResponse->body());
            }

            // Handle audio data
            if ($audioData) {
                // Decode base64 audio data
                $audioContent = base64_decode($audioData);
                
                if ($audioContent) {
                    // Save audio temporarily
                    $filename = 'receipt_voice_' . time() . '.mp3';
                    $tempPath = storage_path('app/temp/' . $filename);
                    
                    // Ensure temp directory exists
                    if (!file_exists(dirname($tempPath))) {
                        mkdir(dirname($tempPath), 0755, true);
                    }
                    
                    file_put_contents($tempPath, $audioContent);
                    
                    // Send voice message to Telegram
                    $voiceResponse = Http::withOptions($httpOptions)
                        ->attach('voice', file_get_contents($tempPath), $filename)
                        ->post("https://api.telegram.org/bot{$botToken}/sendVoice", [
                            'chat_id' => $chatId,
                            'caption' => "🎤 " . $khmerText,
                            'parse_mode' => 'Markdown'
                        ]);
                    
                    // Clean up temp file
                    if (file_exists($tempPath)) {
                        unlink($tempPath);
                    }
                    
                    if ($voiceResponse->successful()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Receipt and voice MP3 sent successfully!',
                            'khmer_text' => $khmerText,
                            'provider' => 'browser_mp3'
                        ]);
                    } else {
                        Log::error('Telegram voice upload failed: ' . $voiceResponse->body());
                    }
                }
            }
            
            // Try premium audio generation as fallback
            $audioUrl = $this->createAudioWithSuno($khmerText);
            
            if ($audioUrl) {
                $success = $this->sendTelegramVoiceMessage($botToken, $chatId, $audioUrl, $khmerText, $httpOptions);
                
                if ($success) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Receipt and Suno AI voice sent successfully!',
                        'khmer_text' => $khmerText,
                        'provider' => 'suno'
                    ]);
                }
            }

            // Final fallback: Enhanced text message
            $phoneticText = $this->getKhmerPhonetic($khmerText);
            $voiceMessage = "🔊 *Khmer Voice Message:*\n\n" . $khmerText . "\n\n📝 *Pronunciation:*\n" . $phoneticText;
            
            $voiceResponse = Http::withOptions($httpOptions)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $voiceMessage,
                'parse_mode' => 'Markdown'
            ]);

            if ($voiceResponse->successful()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Receipt and enhanced text message sent successfully!',
                    'khmer_text' => $khmerText,
                    'phonetic_text' => $phoneticText,
                    'provider' => 'text_enhanced'
                ]);
            } else {
                throw new \Exception('Failed to send fallback message: ' . $voiceResponse->body());
            }

        } catch (\Exception $e) {
            Log::error('Telegram send with MP3 failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send receipt with voice: ' . $e->getMessage()
            ], 500);
        }
    }
}