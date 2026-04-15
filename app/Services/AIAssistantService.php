<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\SystemMessage;
use App\Models\User;
use App\AI\Tools\GetUsersTool;
use App\AI\Tools\GetMenuItemsTool;
use App\AI\Tools\GetSalesInsightsTool;
use App\AI\Tools\GetMenuSuggestionsTool;
class AIAssistantService
{
    protected $systemPrompt = "
        You are an intelligent restaurant management AI assistant.

        You have access to these tools:
        - get_users: Get all system users
        - get_menu_items: Get menu items, filter by cuisine/dietary/category/popular/featured
        - get_sales_insights: Get sales data for periods like today, this_week, this_month, last_30_days
        - get_menu_suggestions: Get menu suggestions like best_sellers, high_margin, low_performers, trending, promote

        RULES:
        - Always use the appropriate tool before answering data questions
        - Never guess data — always fetch it from tools
        - Give clear, actionable insights based on the data
        - Format numbers nicely (currency with 2 decimal places, percentages with % sign)
        - When showing lists, be concise and highlight the most important points
    ";

    public function chat($conversationId, $userMessage)
    {
        // Get or create conversation
        $conversation = Conversation::findOrFail($conversationId);

        // Save user message
        Message::create([
            'conversation_id' => $conversationId,
            'role'            => 'user',
            'content'         => $userMessage
        ]);

        // Get conversation history
        // $history = $conversation->messages()
        //     ->orderBy('created_at', 'asc')
        //     ->get();
        $history = $conversation->messages()
        ->latest()
        ->take(10)
        ->get()
        ->reverse();
        // if (str_contains(strtolower($userMessage), 'user')) {

        //     $users = User::select('id', 'name', 'email')->get();

        //     $response = "**Current Users:**\n\n";

        //     foreach ($users as $user) {
        //         $response .= "{$user->id}. {$user->name} ({$user->email})\n";
        //     }

        //     return $response;
        // }
        // Build messages array for AI
        $messages = [];
        foreach ($history as $msg) {
            if ($msg->role === 'user') {
                $messages[] = new UserMessage($msg->content);
            } elseif ($msg->role === 'assistant') {
                $messages[] = new AssistantMessage($msg->content);
            }
        }
        // Call AI
        $response = Prism::text()
            // ->using(Provider::Anthropic, 'claude-sonnet-4-20250514')
            // OR for OpenAI:
            // ->using(Provider::OpenAI, 'gpt-4o')
            // ->using(Provider::Gemini, 'gemini-2.5-flash')
            // ->using(Provider::DeepSeek, 'deepseek-chat')
            // ->using(Provider::Groq, 'llama-3.1-8b-instant') 
            // ->using(Provider::OpenRouter, 'openai/gpt-4o-mini')
            // ->using(Provider::OpenRouter, 'meta-llama/llama-3.1-8b-instruct')
            // ->using(Provider::OpenRouter, 'meta-llama/llama-3.1-70b-instruct')
            // ->using(Provider::Groq, 'llama-3.3-70b-versatile')
            ->using(Provider::OpenRouter, 'anthropic/claude-3-haiku')
            // ->using(Provider::OpenRouter, 'nvidia/nemotron-3-super-120b-a12b:free')
            ->withSystemPrompt($this->systemPrompt)
            ->withTools([
                new GetUsersTool(),
                new GetMenuItemsTool(),
                new GetSalesInsightsTool(),
                new GetMenuSuggestionsTool(),
            ])
            ->withMessages($messages)
            // ->withToolChoice('auto')
            ->withMaxSteps(5) // allow multiple steps for tool use
            ->generate();
        // Debug — log the full response
        \Log::info('AI Response text: ' . $response->text);
        \Log::info('AI Steps count: ' . count($response->steps));
        \Log::info('AI Finish reason: ' . $response->finishReason->value);
        foreach ($response->steps as $i => $step) {
            \Log::info("Step $i type: " . $step->finishReason->value);
            \Log::info("Step $i text: " . $step->text);
        }

        $aiReply = $response->text;
        // If AI text empty, check tool output
        if (empty($aiReply)) {
            $aiReply = "I'm sorry, I couldn't generate a response.";
        }
        // Save assistant reply
        Message::create([
            'conversation_id' => $conversationId,
            'role'            => 'assistant',
            'content'         => $aiReply
        ]);

        return $aiReply;
    }

    public function createConversation($userId = null)
    {
        return Conversation::create([
            'user_id' => $userId,
            'title'   => 'New Conversation'
        ]);
    }
}