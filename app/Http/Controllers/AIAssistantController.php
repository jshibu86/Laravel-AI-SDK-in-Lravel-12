<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\AIAssistantService;
use Illuminate\Http\Request;

class AIAssistantController extends Controller
{
    protected $aiService;

    public function __construct(AIAssistantService $aiService)
    {
        $this->aiService = $aiService;
    }

    // Show chat page
    public function index()
    {
        $conversations = Conversation::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ai.chat', compact('conversations'));
    }

    // Create new conversation
    public function newConversation()
    {
        $conversation = $this->aiService->createConversation(auth()->id());

        return response()->json([
            'success'         => true,
            'conversation_id' => $conversation->id
        ]);
    }

    // Send message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message'         => 'required|string|max:5000'
        ]);

        try {
            $reply = $this->aiService->chat(
                $request->conversation_id,
                $request->message
            );

            return response()->json([
                'success' => true,
                'reply'   => $reply
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'AI service failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get conversation messages
    public function getMessages($conversationId)
    {
        $conversation = Conversation::with('messages')
            ->findOrFail($conversationId);

        return response()->json([
            'success'  => true,
            'messages' => $conversation->messages
        ]);
    }

    // Stream response (for real-time typing effect)
    public function streamMessage(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message'         => 'required|string'
        ]);

        return response()->stream(function () use ($request) {
            $response = Prism::text()
                // ->using(Provider::Anthropic, 'claude-sonnet-4-20250514')
                // ->using(Provider::Gemini, 'gemini-2.5-flash')
                // ->using(Provider::DeepSeek, 'deepseek-chat')
                // ->using(Provider::OpenRouter, 'nvidia/nemotron-3-super-120b-a12b:free')
                // ->using(Provider::OpenRouter, 'openai/gpt-4o-mini')
                // ->using(Provider::OpenRouter, 'meta-llama/llama-3.1-8b-instruct')
                // ->using(Provider::OpenRouter, 'meta-llama/llama-3.1-70b-instruct')
                //  ->using(Provider::Groq, 'llama-3.1-8b-instant') 
                ->using(Provider::OpenRouter, 'anthropic/claude-3-haiku')
                ->withSystemPrompt("You are a helpful restaurant POS assistant.")
                ->withPrompt($request->message)
                ->stream();

            foreach ($response as $chunk) {
                echo "data: " . json_encode(['text' => $chunk->text]) . "\n\n";
                ob_flush();
                flush();
            }

            echo "data: [DONE]\n\n";

        }, 200, [
            'Content-Type'      => 'text/event-stream',
            'Cache-Control'     => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}