<?php
namespace App\Services\AI;
class AIConfig {
    public static function getProviders(): array {
        return [
            'openai' => ['label' => 'OpenAI', 'icon' => 'heroicon-o-cpu-chip'],
            'anthropic' => ['label' => 'Anthropic', 'icon' => 'heroicon-o-sparkles'],
            'ollama' => ['label' => 'Ollama (Local)', 'icon' => 'heroicon-o-server'],
        ];
    }
}
