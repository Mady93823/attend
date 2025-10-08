<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\ChatBot;
use App\Models\Setting;
use App\Services\ChatBotService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatBotController extends Controller
{
    protected $chatBotService;

    public function __construct(ChatBotService $chatBotService)
    {
        $this->middleware('auth');
        $this->chatBotService = $chatBotService;
    }

    /**
     * Send a message to the chatbot
     */
    public function sendMessage(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'message' => 'required|string|max:1000',
                'session_id' => 'nullable|string',
                'context' => 'nullable|string'
            ]);

            // Check if chatbot is enabled
            $settings = Setting::first();
            if (!$settings || !$settings->chatbot_enabled) {
                return response()->json([
                    'error' => 'Chatbot is currently disabled'
                ], 403);
            }

            $sessionId = $request->session_id ?: Str::uuid()->toString();
            $userId = Auth::id();

            // Store user message
            $userMessage = ChatBot::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'role' => 'user',
                'message' => $request->message,
                'context' => $request->context
            ]);

            // Get conversation history
            $conversationHistory = ChatBot::conversationHistory($sessionId)
                ->take(10) // Limit to last 10 messages
                ->get();

            // Process the message and get AI response
            $aiResponse = $this->chatBotService->processMessage(
                $request->message,
                $request->context,
                $conversationHistory,
                $settings
            );

            // Store AI response
            $assistantMessage = ChatBot::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'role' => 'assistant',
                'message' => $aiResponse['message'],
                'metadata' => $aiResponse['metadata'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'session_id' => $sessionId,
                'response' => $aiResponse['message'],
                'metadata' => $aiResponse['metadata'] ?? null
            ]);

        } catch (\Exception $e) {
            Log::error('ChatBot Error: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Sorry, I encountered an error processing your request. Please try again.'
            ], 500);
        }
    }

    /**
     * Get conversation history for a session
     */
    public function getHistory(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $history = ChatBot::conversationHistory($request->session_id)
            ->where('user_id', Auth::id())
            ->get()
            ->map(function ($message) {
                return [
                    'role' => $message->role,
                    'message' => $message->message,
                    'timestamp' => $message->created_at->format('Y-m-d H:i:s'),
                    'metadata' => $message->metadata
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }

    /**
     * Clear conversation history for a session
     */
    public function clearHistory(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        ChatBot::forSession($request->session_id)
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation history cleared'
        ]);
    }

    /**
     * Get chatbot status and configuration
     */
    public function getStatus(): JsonResponse
    {
        $settings = Setting::first();
        
        return response()->json([
            'enabled' => $settings ? $settings->chatbot_enabled : false,
            'model' => $settings ? $settings->chatbot_model : 'gemini-pro',
            'provider' => $settings ? $settings->chatbot_api_provider : 'gemini'
        ]);
    }

    /**
     * Test chatbot API connection
     */
    public function testConnection(Request $request): JsonResponse
    {
        try {
            Log::info('Chatbot test connection request received', [
                'request_data' => $request->all(),
                'headers' => $request->headers->all(),
                'method' => $request->method(),
                'url' => $request->fullUrl()
            ]);

            $request->validate([
                'provider' => 'required|in:gemini,openai',
                'api_key' => 'required|string',
                'model' => 'required|string'
            ]);

            Log::info('Validation passed, creating test messages');

            // Create a temporary test message in the proper format
            $testMessages = [
                [
                    'role' => 'user',
                    'content' => 'Hello, this is a connection test. Please respond with a simple confirmation.'
                ]
            ];
            
            Log::info('Calling ChatBotService with parameters', [
                'provider' => $request->provider,
                'model' => $request->model,
                'api_key_length' => strlen($request->api_key)
            ]);

            // Test the API connection using the ChatBotService
            $response = $this->chatBotService->callAI(
                $testMessages,
                null,
                $request->provider,
                $request->api_key,
                $request->model
            );

            Log::info('ChatBotService response received', ['response' => $response]);

            if ($response) {
                return response()->json([
                    'success' => true,
                    'message' => 'API connection successful',
                    'response' => $response
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'API connection failed'
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Chatbot API test failed: ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'API connection failed: ' . $e->getMessage()
            ], 400);
        }
    }
}
