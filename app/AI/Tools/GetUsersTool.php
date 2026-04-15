<?php

namespace App\AI\Tools;

use Prism\Prism\Tool;
use Prism\Prism\ValueObjects\ToolOutput;
use App\Models\User;

class GetUsersTool extends Tool
{
    public function name(): string
    {
        return 'get_users';
    }

    public function description(): string
    {
        return "Retrieve all users from the database including id, name, and email.";
    }

    public function parameters(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => [
                    'type'        => 'string',
                    'description' => 'User question about users'
                ],
            ],
            'required' => ['query'],
        ];
    }

    // Fix: use ...$args and return ToolOutput|string
    public function handle(...$args): ToolOutput|string
    {
        $query = $args['query'] ?? $args[0] ?? '';

        \Log::info("GetUsersTool executed with query: " . $query);

        $users = User::select('id', 'name', 'email')
            ->orderBy('id')
            ->get();

        return new ToolOutput(json_encode([
            'total' => $users->count(),
            'users' => $users->values()
        ]));
    }
}