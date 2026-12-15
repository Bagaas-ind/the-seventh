<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProtectedUploadTest extends TestCase
{
    public function test_upload_endpoint_requires_admin_authentication(): void
    {
        $response = $this->postJson('/api/upload');

        $response->assertUnauthorized();
    }
}
