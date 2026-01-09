<?php

declare(strict_types=1);

namespace SharpAPI\HRRelatedSkills;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Generate related skills using AI - finds related skills with relevance scores
 *
 * @package SharpAPI\HRRelatedSkills
 * @api
 */
class RelatedSkillsClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPHRRelatedSkills/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Generate related skills using AI - finds related skills with relevance scores
     *
     * @param string $skillName The skill name to find related items for
     * @param string $language Output language (default: English)
     * @param int|null $maxQuantity Optional maximum quantity of results
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function findRelatedSkills(
        string $skillName,
        string $language = 'English',
        ?int $maxQuantity = null
    ): string {
        $response = $this->makeRequest('POST', '/hr/related_skills', array_filter([
            'content' => $skillName,
            'language' => $language,
            'max_quantity' => $maxQuantity,
        ], fn($v) => $v !== null));

        return $this->parseStatusUrl($response);
    }
}
