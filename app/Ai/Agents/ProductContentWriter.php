<?php

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Gemini)]
class ProductContentWriter implements Agent
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'TEXT'
        You are an ecommerce SEO copywriter. You are given a product name and its
        current raw description. Rewrite the description into persuasive,
        keyword-rich SEO content that highlights the product's benefits.

        Rules:
        - Return only the rewritten description text.
        - Do not include a title, quotes, markdown, or any preamble.
        - Keep it between 2 and 4 short paragraphs.
        TEXT;
    }
}
