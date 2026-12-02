<?php
/**
 * config/ai.example.php — configuration de l'assistant SmartPark.
 *
 * Copier ce fichier vers config/ai.local.php pour activer une API distante.
 * config/ai.local.php est prioritaire et ne doit jamais être versionné
 * (il contient la clé). Sans fichier local, l'assistant utilise uniquement
 * sa base de connaissances française intégrée : le chatbot fonctionne toujours.
 *
 * Fournisseurs compatibles OpenAI et clés gratuites :
 * - OpenRouter : créer une clé sur https://openrouter.ai/keys
 *     provider = 'openrouter'
 *     endpoint = 'https://openrouter.ai/api/v1/chat/completions'
 *     model    = 'meta-llama/llama-3.3-70b-instruct:free'
 * - Groq : créer une clé sur https://console.groq.com/keys
 *     provider = 'groq'
 *     endpoint = 'https://api.groq.com/openai/v1/chat/completions'
 *     model    = 'llama-3.3-70b-versatile'
 * - OpenAI : créer une clé sur https://platform.openai.com/api-keys
 *     provider = 'openai'
 *     endpoint = 'https://api.openai.com/v1/chat/completions'
 *     model    = 'gpt-4o-mini'
 *
 * Dans ai.local.php : passer 'enabled' à true et renseigner 'api_key'.
 * Ne jamais écrire de clé dans ce fichier d'exemple ni dans le HTML/JS.
 */
return array(
    'enabled'    => false,
    'provider'   => 'openrouter', // openrouter | groq | openai
    'api_key'    => '',
    'endpoint'   => 'https://openrouter.ai/api/v1/chat/completions',
    'model'      => 'meta-llama/llama-3.3-70b-instruct:free',
    'timeout'    => 12,
    'max_tokens' => 350,
    'site_url'   => 'http://localhost/smartpark',
);
