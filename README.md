![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI PHP Client")

# Hr Related Skills API for PHP

## 💼 Generate related skills using AI - finds related skills with relevance scores

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/php-hr-related-skills.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-hr-related-skills)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/php-hr-related-skills.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-hr-related-skills)

Check the full documentation on the [Hr Related Skills API for PHP API](https://sharpapi.com/en/catalog/ai/hr-tech/related-skills-generator) page.

---

## Quick Links

| Resource | Link |
|----------|------|
| **Main API Documentation** | [Authorization, Webhooks, Polling & More](https://documenter.getpostman.com/view/31106842/2s9Ye8faUp) |
| **Postman Documentation** | [View Docs](https://documenter.getpostman.com/view/31106842/2sBXVeGsaD) |
| **Product Details** | [SharpAPI.com](https://sharpapi.com/en/catalog/ai/hr-tech/related-skills-generator) |
| **SDK Libraries** | [GitHub - SharpAPI SDKs](https://github.com/sharpapi) |

---

## Requirements

- PHP >= 8.0

---

## Installation

### Step 1. Install the package via Composer:

```bash
composer require sharpapi/php-hr-related-skills
```

### Step 2. Visit [SharpAPI](https://sharpapi.com/) to get your API key.

---
## Laravel Integration

Building a Laravel application? Check the Laravel package version for better integration.

---

## What it does

Generate related skills using AI - finds related skills with relevance scores

---

## Usage
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use SharpAPI\HRRelatedSkills\RelatedSkillsClient;
use GuzzleHttp\Exception\GuzzleException;

$apiKey = 'your_api_key_here';
$client = new RelatedSkillsClient(apiKey: $apiKey);

try {
    $statusUrl = $client->findRelatedSkills(
        content: 'Your text content here',
        language: 'English'
    );

    // Optional: Configure polling
    $client->setApiJobStatusPollingInterval(10);
    $client->setApiJobStatusPollingWait(180);

    // Fetch results (polls automatically)
    $result = $client->fetchResults($statusUrl);
    $resultData = $result->getResultJson();

    echo $resultData;
} catch (GuzzleException $e) {
    echo "API error: " . $e->getMessage();
}
```

---

## Example Response
```json

{
    "data": {
        "type": "api_job_result",
        "id": "bac70cd7-5347-4443-9632-c82019f73e9a",
        "attributes": {
            "status": "success",
            "type": "hr_related_skills",
            "result": {
                "skill": "Quicken",
                "related_skills": [
                    {
                        "name": "Accounting",
                        "weight": 8.7
                    },
                    {
                        "name": "Bookkeeping",
                        "weight": 7
                    },
                    {
                        "name": "Financial Management",
                        "weight": 6.8
                    },
                    {
                        "name": "Financial Reporting",
                        "weight": 7.5
                    },
                    {
                        "name": "Microsoft Excel",
                        "weight": 6.5
                    },
                    {
                        "name": "QuickBooks",
                        "weight": 9.2
                    }
                ]
            }
        }
    }
}

```
---

## Links

Learn more about the [Related Skills Generator API](https://sharpapi.com/en/catalog/ai/hr-tech/related-skills-generator) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Skills Database API](https://sharpapi.com/en/catalog/utility/skills-database-api)
- [Related Job Positions Generator API](https://sharpapi.com/en/catalog/ai/hr-tech/related-job-positions-generator)
- [Resume/CV Parsing API](https://sharpapi.com/en/catalog/ai/hr-tech/resume-cv-parsing)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

---

## Credits

- [A2Z WEB LTD](https://github.com/a2zwebltd)
- [Dawid Makowski](https://github.com/makowskid)
- Boost your [PHP AI](https://sharpapi.com/) capabilities!

---

## License

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## Social Media

🚀 For the latest news, tutorials, and case studies, don't forget to follow us on:
- [SharpAPI X (formerly Twitter)](https://x.com/SharpAPI)
- [SharpAPI YouTube](https://www.youtube.com/@SharpAPI)
- [SharpAPI Vimeo](https://vimeo.com/SharpAPI)
- [SharpAPI LinkedIn](https://www.linkedin.com/products/a2z-web-ltd-sharpapicom-automate-with-aipowered-api/)
- [SharpAPI Facebook](https://www.facebook.com/profile.php?id=61554115896974)
