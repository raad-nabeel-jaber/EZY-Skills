<?php

namespace App\Http\Controllers;

use App\Events\NewMessage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    /**
     * Send a new message and broadcast it.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'chat_room' => 'nullable|string',
        ]);

        $user = Auth::user();
        $message = $request->input('message');
        $chatRoom = $request->input('chat_room');

        // Broadcast the user message
        event(new NewMessage($message, $user, $chatRoom));

        // Generate and send bot response
        $botResponse = $this->generateBotResponse($message);
        
        // Create bot user (or use a dedicated bot user)
        $botUser = new \stdClass();
        $botUser->id = 0; // Bot ID
        $botUser->name = 'Assistant';
        
        // Broadcast bot response immediately
        event(new NewMessage($botResponse, $botUser, $chatRoom));

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully',
            'data' => [
                'message' => $message,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                ],
                'chat_room' => $chatRoom,
                'timestamp' => now()->toISOString(),
            ],
            'bot_response' => [
                'message' => $botResponse,
                'user' => [
                    'id' => 0,
                    'name' => 'Assistant',
                ],
                'timestamp' => now()->toISOString(),
            ]
        ]);
    }

    private function generateBotResponse(string $userMessage): string
    {
        $lowerMessage = strtolower($userMessage);
        
        if (strpos($lowerMessage, 'course') !== false) {
            return "We offer various courses in Marketing and Development. Each course is designed to help you master new skills. Would you like to know more about beginner or advanced courses?";
        } elseif (strpos($lowerMessage, 'enroll') !== false || strpos($lowerMessage, 'join') !== false) {
            return "Enrolling is easy! Simply browse our courses, select the one you're interested in, and click the enroll button. You'll need to create an account first if you haven't already.";
        } elseif (strpos($lowerMessage, 'price') !== false || strpos($lowerMessage, 'cost') !== false || strpos($lowerMessage, 'fee') !== false) {
            return "Our courses have different pricing tiers. We offer flexible payment options to suit your needs. Visit our pricing page for detailed information about course costs and payment plans.";
        } elseif (strpos($lowerMessage, 'support') !== false || strpos($lowerMessage, 'help') !== false || strpos($lowerMessage, 'contact') !== false) {
            return "Our support team is here to help! You can reach us through the contact form on our website, or email us directly at support@example.com. We typically respond within 24 hours.";
        } elseif (strpos($lowerMessage, 'hello') !== false || strpos($lowerMessage, 'hi') !== false) {
            return "Hello! I'm your course assistant. How can I help you today? I can provide information about courses, enrollment, pricing, and support.";
        } else {
            return "I'm here to help with course-related questions. Try asking about courses, enrollment, pricing, or support. Is there something specific you'd like to know?";
        }
    }

    /**
     * Get user notifications.
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        
        $notifications = $user
            ->notifications()
            ->with('notifiable')
            ->latest()
            ->get();

        return response()->json([
            'notifications' => $notifications->map(fn($n) => [
                'id' => $n->id,
                'message' => data_get($n->data, 'message'),
                'user_name' => data_get($n->data, 'user_name'),
                'course_name' => data_get($n->data, 'course_name'),
                'created_at' => $n->created_at->diffForHumans(),
                'read_at' => $n->read_at,
            ])
        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(DatabaseNotification $notification): JsonResponse
    {
        $user = Auth::user();
        
        if ($notification->notifiable_id !== $user->id || $notification->notifiable_type !== get_class($user)) {
            abort(403);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    /**
     * Delete notification.
     */
    public function delete(DatabaseNotification $notification): JsonResponse
    {
        $user = Auth::user();
        
        if ($notification->notifiable_id !== $user->id || $notification->notifiable_type !== get_class($user)) {
            abort(403);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted'
        ]);
    }

    /**
     * Get unread notifications count.
     */
    public function unreadCount(): JsonResponse
    {
        $user = Auth::user();
        
        return response()->json([
            'unread_count' => $user->unreadNotifications()->count()
        ]);
    }
}
