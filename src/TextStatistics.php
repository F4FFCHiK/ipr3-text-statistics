<?php

namespace App;

class TextStatistics
{
    /**
     * Подсчитывает количество слов в тексте
     * 
     * @param string $text Текст для анализа
     * @return int Количество слов
     */
    public function countWords(string $text): int
    {
        if (empty(trim($text))) {
            return 0;
        }

        // Убираем лишние пробелы и разбиваем по пробелам
        $words = preg_split('/\s+/', trim($text));
        
        // Фильтруем пустые элементы
        $words = array_filter($words, function($word) {
            return !empty($word);
        });

        return count($words);
    }

    /**
     * Подсчитывает количество предложений в тексте
     * 
     * @param string $text Текст для анализа
     * @return int Количество предложений
     */
    public function countSentences(string $text): int
    {
        if (empty(trim($text))) {
            return 0;
        }

        // Удаляем лишние пробелы
        $text = trim($text);

        // Ищем предложения по знакам окончания: . ! ? 
        // Учитываем, что точка может быть в сокращениях и числах
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        // Фильтруем пустые элементы
        $sentences = array_filter($sentences, function($sentence) {
            return !empty(trim($sentence));
        });

        return count($sentences);
    }

    /**
     * Вычисляет среднюю длину слова в тексте
     * 
     * @param string $text Текст для анализа
     * @return float Средняя длина слова
     */
    public function getAverageWordLength(string $text): float
    {
        $words = $this->getWords($text);

        if (empty($words)) {
            return 0.0;
        }

        $totalLength = 0;
        foreach ($words as $word) {
            // Убираем знаки препинания для подсчета длины
            $cleanWord = preg_replace('/[^\p{L}\p{N}]/u', '', $word);
            $totalLength += mb_strlen($cleanWord, 'UTF-8');
        }

        return round($totalLength / count($words), 2);
    }

    /**
     * Вспомогательный метод для получения массива слов
     * 
     * @param string $text Текст для разбора
     * @return array Массив слов
     */
    private function getWords(string $text): array
    {
        if (empty(trim($text))) {
            return [];
        }

        $words = preg_split('/\s+/', trim($text));
        return array_filter($words, function($word) {
            return !empty($word);
        });
    }
}

