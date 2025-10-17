<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class UsineBenHamdaRanimControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/usine/ben/hamda/ranim');

        self::assertResponseIsSuccessful();
    }
}
