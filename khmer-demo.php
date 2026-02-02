<?php
/**
 * Khmer Voice AI Demo Script
 * Run: php khmer-demo.php
 */

class KhmerVoiceDemo {
    
    public function numberToKhmer($number) {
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
                $khmerNumber .= $char;
            }
        }
        
        return $khmerNumber;
    }
    
    public function getKhmerPhonetic($khmerText) {
        $phoneticMap = [
            // Numbers
            '០' => 'soon', '១' => 'muəy', '២' => 'pii', '៣' => 'bəy', '៤' => 'buən',
            '៥' => 'pram', '៦' => 'pram muəy', '៧' => 'pram pii', '៨' => 'pram bəy', '៩' => 'pram buən',
            
            // Phrases
            'បានទទួល' => 'baan tɔtuəl',
            'ដុល្លារ' => 'dol laa',
            'សួស្តី' => 'suəs dəy',
            'អរគុណ' => 'ɔɔ kun',
            'សម្រាប់' => 'sɑm rap',
            'ការទិញ' => 'kaa tɨɲ',
            'សរុប' => 'sɑ rop',
            'ទាំងអស់' => 'teaŋ ɑh',
        ];

        $phonetic = $khmerText;
        foreach ($phoneticMap as $khmer => $pronunciation) {
            $phonetic = str_replace($khmer, $pronunciation, $phonetic);
        }

        return trim(preg_replace('/\s+/', ' ', $phonetic));
    }
    
    public function demo() {
        echo "🎤 Khmer Voice AI Demo\n";
        echo "=====================\n\n";
        
        $testAmounts = [25.50, 100.00, 15.75, 999.99];
        
        foreach ($testAmounts as $amount) {
            echo "💰 Amount: $" . number_format($amount, 2) . "\n";
            
            $khmerAmount = $this->numberToKhmer($amount);
            $khmerText = "បានទទួល " . $khmerAmount . " ដុល្លារ";
            $phoneticText = $this->getKhmerPhonetic($khmerText);
            
            echo "🇰🇭 Khmer: " . $khmerText . "\n";
            echo "🔊 Phonetic: " . $phoneticText . "\n";
            echo "📝 Meaning: Received " . number_format($amount, 2) . " dollars\n";
            echo str_repeat("-", 50) . "\n\n";
        }
        
        echo "🌟 Additional Phrases:\n";
        $phrases = [
            'សួស្តី' => 'Hello',
            'អរគុណ' => 'Thank you',
            'សម្រាប់ការទិញ' => 'for shopping',
            'សរុបទាំងអស់' => 'Total amount'
        ];
        
        foreach ($phrases as $khmer => $english) {
            $phonetic = $this->getKhmerPhonetic($khmer);
            echo "🇰🇭 $khmer → 🔊 $phonetic ($english)\n";
        }
        
        echo "\n✅ Demo complete! Use these in your POS system.\n";
    }
}

// Run the demo
$demo = new KhmerVoiceDemo();
$demo->demo();
?>