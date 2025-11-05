<?php

function reverseWords($text) {
    $result = '';
    $currentWord = '';
    
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        
        if (ctype_alpha($char)) {
            $currentWord .= $char;
        } else {
            if ($currentWord !== '') {
                $result .= reverseOneWord($currentWord);
                $currentWord = '';
            }
            $result .= $char;
        }
    }
    
    if ($currentWord !== '') {
        $result .= reverseOneWord($currentWord);
    }
    
    return $result;
}

function reverseOneWord($word) {
    $reversed = '';
    $letters = [];
    
    for ($i = 0; $i < strlen($word); $i++) {
        $letters[] = $word[$i];
    }
    
    $reversedLetters = array_reverse($letters);
    
    for ($i = 0; $i < count($letters); $i++) {
        $originalChar = $letters[$i];
        $reversedChar = $reversedLetters[$i];
        
        if (ctype_upper($originalChar)) {
            $reversed .= strtoupper($reversedChar);
        } else {
            $reversed .= strtolower($reversedChar);
        }
    }
    
    return $reversed;
}

echo "=== Тесты ===\n";

$tests = [
    'Cat' => 'Tac',
    'houSe' => 'esuOh', 
    'cat,' => 'tac,',
    'third-part' => 'driht-trap',
    'elEpHant' => 'tnAhPele'
];

foreach ($tests as $input => $expected) {
    $result = reverseWords($input);
    $status = $result === $expected ? '✓ OK' : '✗ FAIL';
    echo "$status: '$input' -> '$result' (ожидалось: '$expected')\n";
}

?>