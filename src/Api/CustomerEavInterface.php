<?php
/**
 * Copyright 2026 Gustavo Ulyssea
 * Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:
 * The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
 * THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
 */

namespace GustavoUlyssea\LaravelCore\Api;

interface CustomerEavInterface
{
    // -----------------------------------------------------------------------------
    // Provedor de LLM
    // -----------------------------------------------------------------------------
    public const LLM_PROVIDER = 'llm_provider';
    public const LLM_MODEL = 'llm_model';
    public const LLM_TEMPERATURE = 'llm_temperature';
    public const LLM_MAX_TOKENS = 'llm_max_tokens';
    public const OLLAMA_BASE_URL = 'ollama_base_url';
    public const OPENAI_API_KEY = 'openai_api_key';
    public const OPENAI_BASE_URL = 'openai_base_url';
    public const GOOGLE_API_KEY = 'google_api_key';
    public const ANTHROPIC_API_KEY = 'anthropic_api_key';

    // -----------------------------------------------------------------------------
    // Embeddings (RAG)
    // -----------------------------------------------------------------------------
    public const EMBEDDING_PROVIDER = 'embedding_provider';
    public const EMBEDDING_MODEL = 'embedding_model';

    // -----------------------------------------------------------------------------
    // Redis
    // -----------------------------------------------------------------------------
    public const REDIS_URL = 'redis_url';

    // -----------------------------------------------------------------------------
    // Qdrant
    // -----------------------------------------------------------------------------
    public const QDRANT_URL = 'qdrant_url';

    // -----------------------------------------------------------------------------
    // E-commerce
    // -----------------------------------------------------------------------------
    public const ECOMMERCE_PLATFORM = 'ecommerce_platform';
    // Magento (valores já existentes mantidos)
    public const MAGENTO_BASE_URL = 'magento_base_url';
    public const MAGENTO_REST_URL = 'magento_rest_url';
    public const MAGENTO_GRAPHQL_URL = 'magento_graphql_url';
    public const MAGENTO_REST_TOKEN = 'magento_rest_token';
    public const ECOMMERCE_ORDER_ID_REGEX = 'ecommerce_order_id_regex';
    public const MAGENTO_API_URL = 'magento_api_url';
    public const MAGENTO_API_KEY = 'magento_api_key';
    public const SHOPIFY_STORE_URL = 'shopify_store_url';
    public const SHOPIFY_STOREFRONT_ACCESS_TOKEN = 'shopify_storefront_access_token';
    public const SHOPIFY_ADMIN_ACCESS_TOKEN = 'shopify_admin_access_token';

    // -----------------------------------------------------------------------------
    // API FastAPI
    // -----------------------------------------------------------------------------
    public const API_HOST = 'api_host';
    public const API_PORT = 'api_port';

    // -----------------------------------------------------------------------------
    // LangSmith
    // -----------------------------------------------------------------------------
    public const LANGSMITH_TRACING = 'langsmith_tracing';
    public const LANGSMITH_ENDPOINT = 'langsmith_endpoint';
    public const LANGSMITH_API_KEY = 'langsmith_api_key';
    public const LANGSMITH_PROJECT = 'langsmith_project';

    // -----------------------------------------------------------------------------
    // Debug
    // -----------------------------------------------------------------------------
    public const ENABLE_DEBUG_LOG = 'enable_debug_log';

    // -----------------------------------------------------------------------------
    // LLM — thinking / reasoning
    // -----------------------------------------------------------------------------
    public const ALLOW_THINKING = 'allow_thinking';
}
