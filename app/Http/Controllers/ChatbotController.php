<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class ChatbotController extends Controller
{
    // Display the full chatbot page
    public function index(Request $request)
    {
        $chatHistory = $request->session()->get('chat_history', []);

        return view('chatbot.index', compact('chatHistory'));
    }


    // Process the user's question
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'source' => 'nullable|in:page,widget',
        ]);

        $message = trim($request->input('message'));

        // Identify the chatbot source
        $source = $request->input('source') ?? 'page';

        // Find the most relevant FAQ
        $faq = $this->findBestFaq($message);

        // Generate chatbot response
        if ($faq) {
            $reply = $faq->answer;
        } else {
            $reply = "Sorry, I couldn't find a relevant answer to your question. Please try using different keywords or contact the library staff for assistance.";
        }

        // Only save chat history for the full chatbot page
        if ($source === 'page') {

            // Get existing chat history
            $chatHistory = $request->session()->get('chat_history', []);

            // Save user message
            $chatHistory[] = [
                'role' => 'user',
                'message' => $message,
            ];

            // Save chatbot reply
            $chatHistory[] = [
                'role' => 'bot',
                'message' => $reply,
            ];

            // Keep latest 40 messages
            $chatHistory = array_slice($chatHistory, -40);

            // Save updated chat history
            $request->session()->put('chat_history', $chatHistory);
        }

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'user_message' => $message,
                'bot_reply' => $reply,
            ]);
        }

        // Fallback for normal form submission
        return redirect()->route('chatbot.index');
    }


    // Find the most relevant FAQ using keyword scoring
    private function findBestFaq(string $message): ?Faq
    {
        // Normalize the user's question
        $normalize = function (string $text): string {
            $text = strtolower($text);
            $text = preg_replace('/[^a-z0-9]+/', ' ', $text);

            return trim(preg_replace('/\s+/', ' ', $text));
        };

        // Words that do not help identify the topic
        $stopWords = [
            'a', 'an', 'the', 'is', 'are', 'am',
            'i', 'my', 'me', 'you', 'your',
            'how', 'what', 'where', 'when', 'why',
            'can', 'could', 'do', 'does', 'to',
            'for', 'of', 'in', 'on', 'and',
            'it', 'this', 'that', 'with', 'please'
        ];

        // Convert a sentence into useful keywords
        $getWords = function (string $text) use ($normalize, $stopWords): array {
            $text = $normalize($text);
            $words = explode(' ', $text);

            $words = array_filter($words, function ($word) use ($stopWords) {
                return strlen($word) > 2
                    && !in_array($word, $stopWords, true);
            });

            return array_values(array_unique($words));
        };

        $normalizedMessage = $normalize($message);
        $userWords = $getWords($message);

        if (empty($userWords)) {
            return null;
        }

        $bestFaq = null;
        $highestScore = 0;

        foreach (Faq::all() as $faq) {

            $question = $normalize($faq->question);
            $questionWords = $getWords($faq->question);

            // Support comma-separated keywords and phrases
            $keywordPhrases = array_filter(array_map(
                fn ($keyword) => $normalize($keyword),
                explode(',', $faq->keywords ?? '')
            ));

            $keywordWords = [];

            foreach ($keywordPhrases as $phrase) {
                $keywordWords = array_merge(
                    $keywordWords,
                    $getWords($phrase)
                );
            }

            $keywordWords = array_unique($keywordWords);

            // Exact question match has the highest priority
            if ($normalizedMessage === $question) {
                return $faq;
            }

            $score = 0;
            $matchedWords = 0;

            foreach ($userWords as $word) {

                $matched = false;

                // Match complete words, not partial words
                if (in_array($word, $questionWords, true)) {
                    $score += 5;
                    $matched = true;
                }

                if (in_array($word, $keywordWords, true)) {
                    $score += 4;
                    $matched = true;
                }

                if ($matched) {
                    $matchedWords++;
                }
            }

            // Bonus for matching an entire keyword phrase
            foreach ($keywordPhrases as $phrase) {
                if (
                    $phrase !== '' &&
                    str_contains(
                        ' ' . $normalizedMessage . ' ',
                        ' ' . $phrase . ' '
                    )
                ) {
                    $score += 8;
                }
            }

            // Calculate how much of the user's question matched
            $coverage = $matchedWords / count($userWords);

            // Prefer FAQs that cover more of the question
            $finalScore = ($score * $coverage);

            if (
                $score >= 4 &&
                $coverage >= 0.6 &&
                $finalScore > $highestScore
            ) {
                $highestScore = $finalScore;
                $bestFaq = $faq;
            }
        }

        return $bestFaq;
    }


    // Clear full chatbot history
    public function clear(Request $request)
    {
        $request->session()->forget('chat_history');

        return redirect()->route('chatbot.index');
    }
}
