<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\TextStatistics;

class TextStatisticsTest extends TestCase
{
    private TextStatistics $textStatistics;

    /**
     * Инициализация объекта перед каждым тестом
     */
    protected function setUp(): void
    {
        $this->textStatistics = new TextStatistics();
    }

    /**
     * Тест подсчета слов в обычном тексте
     */
    public function testCountWords(): void
    {
        $this->assertEquals(5, $this->textStatistics->countWords("Это тестовый текст для проверки"));
        $this->assertEquals(3, $this->textStatistics->countWords("Привет мир тест"));
        $this->assertEquals(1, $this->textStatistics->countWords("Одно"));
    }

    /**
     * Тест подсчета слов с множественными пробелами
     */
    public function testCountWordsWithMultipleSpaces(): void
    {
        $this->assertEquals(3, $this->textStatistics->countWords("Слово    еще    слово"));
        $this->assertEquals(4, $this->textStatistics->countWords("Один    два   три    четыре"));
    }

    /**
     * Тест подсчета слов с пустым текстом
     */
    public function testCountWordsEmptyText(): void
    {
        $this->assertEquals(0, $this->textStatistics->countWords(""));
        $this->assertEquals(0, $this->textStatistics->countWords("   "));
        $this->assertEquals(0, $this->textStatistics->countWords("\t\n\r"));
    }

    /**
     * Тест подсчета слов с знаками препинания
     */
    public function testCountWordsWithPunctuation(): void
    {
        $this->assertEquals(3, $this->textStatistics->countWords("Привет, мир! Тест."));
        $this->assertEquals(4, $this->textStatistics->countWords("Один, два, три, четыре!"));
    }

    /**
     * Тест подсчета предложений в обычном тексте
     */
    public function testCountSentences(): void
    {
        $this->assertEquals(1, $this->textStatistics->countSentences("Это одно предложение."));
        $this->assertEquals(2, $this->textStatistics->countSentences("Первое предложение. Второе предложение."));
        $this->assertEquals(3, $this->textStatistics->countSentences("Первое. Второе! Третье?"));
    }

    /**
     * Тест подсчета предложений с разными знаками препинания
     */
    public function testCountSentencesWithDifferentEndings(): void
    {
        $this->assertEquals(2, $this->textStatistics->countSentences("Вопрос? Ответ!"));
        $this->assertEquals(3, $this->textStatistics->countSentences("Один. Два? Три!"));
    }

    /**
     * Тест подсчета предложений с пустым текстом
     */
    public function testCountSentencesEmptyText(): void
    {
        $this->assertEquals(0, $this->textStatistics->countSentences(""));
        $this->assertEquals(0, $this->textStatistics->countSentences("   "));
    }

    /**
     * Тест подсчета предложений с множественными знаками препинания
     */
    public function testCountSentencesMultiplePunctuation(): void
    {
        $this->assertEquals(2, $this->textStatistics->countSentences("Первое!!! Второе???"));
        $this->assertEquals(1, $this->textStatistics->countSentences("Одно..."));
    }

    /**
     * Тест подсчета предложений без знаков препинания
     */
    public function testCountSentencesWithoutPunctuation(): void
    {
        // Если нет знаков препинания, считается как одно предложение
        $this->assertEquals(1, $this->textStatistics->countSentences("Текст без знаков препинания"));
    }

    /**
     * Тест средней длины слова в обычном тексте
     */
    public function testGetAverageWordLength(): void
    {
        // "Я" (1 символ), "иду" (4 символа) = (1+4)/2 = 2.5
        $this->assertEquals(2.5, $this->textStatistics->getAverageWordLength("Я иду"));
        
        // "Один" (4), "два" (3), "три" (3) = (4+3+3)/3 = 3.33
        $result = $this->textStatistics->getAverageWordLength("Один два три");
        $this->assertEqualsWithDelta(3.33, $result, 0.01);
    }

    /**
     * Тест средней длины слова с пустым текстом
     */
    public function testGetAverageWordLengthEmptyText(): void
    {
        $this->assertEquals(0.0, $this->textStatistics->getAverageWordLength(""));
        $this->assertEquals(0.0, $this->textStatistics->getAverageWordLength("   "));
    }

    /**
     * Тест средней длины слова с знаками препинания
     */
    public function testGetAverageWordLengthWithPunctuation(): void
    {
        // Знаки препинания не должны учитываться в длине слова
        $result = $this->textStatistics->getAverageWordLength("Привет, мир!");
        // "Привет" = 6, "мир" = 3, среднее = 4.5
        $this->assertEqualsWithDelta(4.5, $result, 0.01);
    }

    /**
     * Тест средней длины слова с числами
     */
    public function testGetAverageWordLengthWithNumbers(): void
    {
        $result = $this->textStatistics->getAverageWordLength("Тест 12345");
        // "Тест" = 4, "12345" = 5, среднее = 4.5
        $this->assertEqualsWithDelta(4.5, $result, 0.01);
    }

    /**
     * Тест средней длины слова с одним словом
     */
    public function testGetAverageWordLengthSingleWord(): void
    {
        $this->assertEquals(5.0, $this->textStatistics->getAverageWordLength("Слово"));
        $this->assertEquals(6.0, $this->textStatistics->getAverageWordLength("Привет"));
    }

    /**
     * Комплексный тест со всеми методами
     */
    public function testComplexTextAnalysis(): void
    {
        $text = "Это первый текст. Он содержит два предложения! Вопрос третий?";
        
        $this->assertEquals(11, $this->textStatistics->countWords($text));
        $this->assertEquals(3, $this->textStatistics->countSentences($text));
        $this->assertGreaterThan(0, $this->textStatistics->getAverageWordLength($text));
    }
}

